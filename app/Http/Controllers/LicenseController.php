<?php

namespace App\Http\Controllers;

use DevRavik\LaravelLicensing\Exceptions\LicenseManagerException;
use DevRavik\LaravelLicensing\Facades\License;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LicenseController extends Controller
{
    /**
     * Display a listing of licenses.
     * Showcases v1.1.0 License::list() method with filtering.
     */
    public function index(Request $request): View
    {
        $filters = [];
        
        // Filter by product if provided
        if ($request->has('product') && $request->product) {
            $filters['product'] = $request->product;
        }

        // Filter by status if provided (v1.1.0 feature)
        if ($request->has('status') && in_array($request->status, ['active', 'expired', 'revoked'])) {
            $filters['status'] = $request->status;
        }

        // Use v1.1.0 list() method for better filtering and pagination
        $licenses = License::list($filters, 15);
        $products = \App\Models\Product::orderBy('name')->get();

        // Get statistics using v1.1.0 getStatistics() method
        $stats = License::getStatistics($filters['product'] ?? null);

        return view('licenses.index', compact('licenses', 'products', 'stats'));
    }

    /**
     * Show the form for creating a new license.
     */
    public function create(Request $request): View
    {
        $users = \App\Models\User::orderBy('name')->get();
        $products = \App\Models\Product::where('is_active', true)->orderBy('name')->get();
        $preselectedOwnerId = $request->query('owner_id', auth()->id());
        $preselectedProduct = $request->query('product');

        return view('licenses.create', compact('users', 'products', 'preselectedOwnerId', 'preselectedProduct'));
    }

    /**
     * Store a newly created license.
     */
    public function store(Request $request): RedirectResponse|View
    {
        $validated = $request->validate([
            'owner_id' => ['required', 'exists:users,id'],
            'product' => ['required', 'string', 'max:255'],
            'seats' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'expires_in_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'metadata_json' => ['nullable', 'string'],
        ]);

        // Get product defaults if product exists in database
        $productModel = \App\Models\Product::where('name', $validated['product'])->first();
        $defaultSeats = $validated['seats'] ?? ($productModel?->default_seats ?? 1);
        $defaultExpiry = $validated['expires_in_days'] ?? $productModel?->default_expiry_days;

        $metadata = [];
        if (! empty($validated['metadata_json'])) {
            $decoded = json_decode($validated['metadata_json'], true);
            $metadata = is_array($decoded) ? $decoded : [];
        }

        $owner = \App\Models\User::findOrFail($validated['owner_id']);
        $builder = License::for($owner)
            ->product($validated['product'])
            ->seats((int) $defaultSeats);

        if (! empty($defaultExpiry)) {
            $builder->expiresInDays((int) $defaultExpiry);
        }

        $license = $builder->create();
        $rawKey = $license->key;

        // Store custom metadata (package creates license without metadata)
        if (! empty($metadata)) {
            $license->metadata = $metadata;
            $license->save();
        }

        return view('licenses.create', [
            'createdLicense' => $license,
            'rawKey' => $rawKey,
            'users' => \App\Models\User::orderBy('name')->get(),
            'products' => \App\Models\Product::where('is_active', true)->orderBy('name')->get(),
            'preselectedOwnerId' => $owner->id,
        ])->with('success', __('License created successfully. Copy the key below — it will not be shown again.'));
    }

    /**
     * Display the specified license.
     */
    public function show(string $license): View|RedirectResponse
    {
        $licenseModel = config('license.license_model');
        $license = $licenseModel::with(['owner', 'activations'])->findOrFail($license);

        return view('licenses.show', compact('license'));
    }

    /**
     * Activate a license with a binding.
     */
    public function activate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
            'binding' => ['required', 'string', 'max:255'],
            'metadata_json' => ['nullable', 'string'],
        ]);

        $metadata = [];
        if (! empty($validated['metadata_json'])) {
            $decoded = json_decode($validated['metadata_json'], true);
            $metadata = is_array($decoded) ? $decoded : [];
        }

        try {
            $activation = License::activate($validated['key'], $validated['binding']);

            // Store activation metadata (package creates activation without metadata)
            if (! empty($metadata) && $activation) {
                $activation->metadata = $metadata;
                $activation->save();
            }

            return redirect()
                ->route('licenses.index')
                ->with('success', __('License activated successfully.'));
        } catch (LicenseManagerException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['key' => $e->getMessage()]);
        }
    }

    /**
     * Revoke the specified license.
     */
    public function revoke(string $license): RedirectResponse
    {
        $licenseModel = config('license.license_model');
        $license = $licenseModel::findOrFail($license);

        $license->revoked_at = now();
        $license->save();

        return redirect()
            ->route('licenses.index')
            ->with('success', __('License revoked successfully.'));
    }

    /**
     * Deactivate a license binding (v1.1.0 feature).
     */
    public function deactivate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
            'binding' => ['required', 'string', 'max:255'],
        ]);

        try {
            $deactivated = License::deactivate($validated['key'], $validated['binding']);

            if ($deactivated) {
                return redirect()
                    ->route('licenses.index')
                    ->with('success', __('License binding deactivated successfully.'));
            }

            return redirect()
                ->back()
                ->withErrors(['binding' => __('Failed to deactivate license binding.')]);
        } catch (LicenseManagerException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['key' => $e->getMessage()]);
        }
    }

    /**
     * Get license statistics (v1.1.0 feature).
     */
    public function statistics(Request $request)
    {
        $product = $request->query('product');
        $stats = License::getStatistics($product);

        if ($request->expectsJson()) {
            return response()->json($stats);
        }

        return view('licenses.statistics', compact('stats', 'product'));
    }

    /**
     * Validate a license key (API-style, returns JSON).
     */
    public function validateLicense(Request $request)
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
        ]);

        try {
            $license = License::validate($validated['key']);

            $response = [
                'valid' => true,
                'product' => $license->getProduct(),
                'seats' => $license->getSeats(),
                'expires_at' => $license->getExpiresAt()?->toIso8601String(),
            ];

            // Include license metadata (set during creation)
            if (isset($license->metadata) && ! empty($license->metadata)) {
                $response['license_metadata'] = $license->metadata;
            }

            return response()->json($response);
        } catch (LicenseManagerException $e) {
            return response()->json([
                'valid' => false,
                'error' => $e->getMessage(),
            ], $e->getStatusCode());
        }
    }

    /**
     * Activate a license via API (JSON request/response).
     */
    public function activateApi(Request $request)
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
            'binding' => ['required', 'string', 'max:255'],
            'metadata' => ['nullable'],
        ]);

        // Handle metadata as array or JSON string
        $metadata = [];
        if (! empty($validated['metadata'])) {
            if (is_string($validated['metadata'])) {
                $decoded = json_decode($validated['metadata'], true);
                $metadata = is_array($decoded) ? $decoded : [];
            } elseif (is_array($validated['metadata'])) {
                $metadata = $validated['metadata'];
            }
        }

        try {
            $activation = License::activate($validated['key'], $validated['binding']);

            if (! empty($metadata) && $activation) {
                $activation->metadata = array_filter($metadata);
                $activation->save();
            }

            // Get the license to include license metadata
            $license = $activation->license;

            $response = [
                'activated' => true,
                'binding' => $activation->getBinding(),
                'activation_metadata' => $activation->metadata ?? [],
            ];

            // Include license metadata (set during creation)
            if (isset($license->metadata) && ! empty($license->metadata)) {
                $response['license_metadata'] = $license->metadata;
            }

            return response()->json($response);
        } catch (LicenseManagerException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], $e->getStatusCode());
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(): View
    {
        $products = Product::withCount('licenses')
            ->orderBy('name')
            ->get();

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        return view('products.create');
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:products,name'],
            'description' => ['nullable', 'string'],
            'default_seats' => ['required', 'integer', 'min:1', 'max:1000'],
            'default_expiry_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'features_json' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        // Parse features JSON
        if (! empty($validated['features_json'])) {
            $decoded = json_decode($validated['features_json'], true);
            $validated['features'] = is_array($decoded) ? $decoded : [];
        }
        unset($validated['features_json']);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', __('Product created successfully.'));
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product): View
    {
        $product->load(['licenses' => fn ($q) => $q->with('owner')->orderByDesc('created_at')]);

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:products,name,'.$product->id],
            'description' => ['nullable', 'string'],
            'default_seats' => ['required', 'integer', 'min:1', 'max:1000'],
            'default_expiry_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'features_json' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        // Parse features JSON
        if (! empty($validated['features_json'])) {
            $decoded = json_decode($validated['features_json'], true);
            $validated['features'] = is_array($decoded) ? $decoded : [];
        }
        unset($validated['features_json']);

        $product->update($validated);

        return redirect()
            ->route('products.show', $product)
            ->with('success', __('Product updated successfully.'));
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->licenses()->count() > 0) {
            return redirect()
                ->route('products.index')
                ->with('error', __('Cannot delete product with existing licenses.'));
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', __('Product deleted successfully.'));
    }
}

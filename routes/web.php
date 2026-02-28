<?php

use App\Http\Controllers\LicenseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalLicenses = 0;
    $activeLicenses = 0;
    $expiredOrRevoked = 0;
    $recentLicenses = collect();
    $totalProducts = 0;
    $activeProducts = 0;

    try {
        $licenseModel = config('license.license_model');
        $allLicenses = $licenseModel::query();
        $totalLicenses = (clone $allLicenses)->count();
        $activeLicenses = (clone $allLicenses)->whereNull('revoked_at')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })->count();
        $expiredOrRevoked = $totalLicenses - $activeLicenses;
        $recentLicenses = $licenseModel::with('owner')
            ->where('owner_id', auth()->id())
            ->where('owner_type', get_class(auth()->user()))
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();
        
        $totalProducts = \App\Models\Product::count();
        $activeProducts = \App\Models\Product::where('is_active', true)->count();
    } catch (\Throwable $e) {
        // Ignore if tables don't exist yet (before migrations)
    }

    return view('dashboard', [
        'totalLicenses' => $totalLicenses,
        'activeLicenses' => $activeLicenses,
        'expiredOrRevoked' => $expiredOrRevoked,
        'recentLicenses' => $recentLicenses,
        'totalProducts' => $totalProducts,
        'activeProducts' => $activeProducts,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // License management (must be before resource to avoid route conflicts)
    Route::post('/licenses/activate', [LicenseController::class, 'activate'])->name('licenses.activate');
    Route::post('/licenses/activate-api', [LicenseController::class, 'activateApi'])->name('licenses.activate.api');
    Route::post('/licenses/deactivate', [LicenseController::class, 'deactivate'])->name('licenses.deactivate');
    Route::post('/licenses/validate', [LicenseController::class, 'validateLicense'])->name('licenses.validate');
    Route::get('/licenses/statistics', [LicenseController::class, 'statistics'])->name('licenses.statistics');
    Route::post('/licenses/{license}/revoke', [LicenseController::class, 'revoke'])->name('licenses.revoke');
    Route::resource('licenses', LicenseController::class)->except(['destroy', 'edit', 'update']);

    // User management
    Route::resource('users', UserController::class)->except(['destroy']);

    // Product management
    Route::resource('products', ProductController::class);
});

require __DIR__.'/auth.php';

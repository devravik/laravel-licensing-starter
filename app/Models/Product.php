<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'default_seats',
        'default_expiry_days',
        'features',
        'price',
        'is_active',
    ];

    protected $casts = [
        'default_seats' => 'integer',
        'default_expiry_days' => 'integer',
        'features' => 'array',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get all licenses for this product.
     */
    public function licenses(): HasMany
    {
        return $this->hasMany(License::class, 'product', 'name');
    }

    /**
     * Get active licenses count.
     */
    public function getActiveLicensesCountAttribute(): int
    {
        return $this->licenses()
            ->whereNull('revoked_at')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->count();
    }
}

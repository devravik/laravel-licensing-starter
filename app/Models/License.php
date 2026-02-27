<?php

namespace App\Models;

use DevRavik\LaravelLicensing\Models\License as BaseLicense;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class License extends BaseLicense
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'lookup_token',
        'product',
        'owner_id',
        'owner_type',
        'seats',
        'expires_at',
        'revoked_at',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'seats' => 'integer',
        'expires_at' => 'datetime',
        'revoked_at' => 'datetime',
        'metadata' => 'array',
    ];

    /**
     * Get the product definition for this license.
     */
    public function productDefinition(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product', 'name');
    }
}

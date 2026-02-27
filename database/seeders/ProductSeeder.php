<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::firstOrCreate(
            ['name' => 'starter'],
            [
                'slug' => 'starter',
                'description' => 'Perfect for small projects and individual developers',
                'default_seats' => 1,
                'default_expiry_days' => 365,
                'features' => ['basic_support', 'community_forum'],
                'price' => 29.00,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['name' => 'pro'],
            [
                'slug' => 'pro',
                'description' => 'For growing businesses with advanced needs',
                'default_seats' => 5,
                'default_expiry_days' => 365,
                'features' => ['priority_support', 'api_access', 'advanced_analytics'],
                'price' => 99.00,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['name' => 'enterprise'],
            [
                'slug' => 'enterprise',
                'description' => 'Full-featured solution for large organizations',
                'default_seats' => 25,
                'default_expiry_days' => 365,
                'features' => ['24/7_support', 'api_access', 'sso', 'custom_integrations', 'dedicated_manager'],
                'price' => 499.00,
                'is_active' => true,
            ]
        );
    }
}

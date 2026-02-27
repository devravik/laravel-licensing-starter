<?php

namespace Database\Seeders;

use App\Models\User;
use DevRavik\LaravelLicensing\Facades\License;
use Illuminate\Database\Seeder;

class LicenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testUser = User::where('email', 'test@example.com')->first();
        $users = User::all();

        if ($users->isEmpty()) {
            $testUser = User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
            $users = collect([$testUser]);
        } else {
            $testUser = $users->first();
        }

        // Ensure we have at least 3 users for variety
        if ($users->count() < 3) {
            $newUsers = User::factory(3 - $users->count())->create();
            $users = $users->merge($newUsers);
        }

        $demoKeys = [];

        // 1. Active Pro license with 2 activations (at seat limit)
        $license1 = License::for($testUser)
            ->product('pro')
            ->seats(2)
            ->expiresInDays(365)
            ->create();
        $key1 = $license1->key;
        $demoKeys['pro-seat-limited'] = $key1;
        License::activate($key1, 'domain-1.example.com');
        License::activate($key1, 'domain-2.example.com');

        // 2. Active Starter license with 1 activation (with metadata)
        $license2 = License::for($testUser)
            ->product('starter')
            ->seats(5)
            ->expiresInDays(365)
            ->create();
        $key2 = $license2->key;
        $demoKeys['starter-active'] = $key2;
        $act2 = License::activate($key2, 'machine-id-abc123');
        $act2->update(['metadata' => ['ip' => '192.168.1.1', 'os' => 'Windows 11']]);

        // 3. Active Enterprise license with no activations (with metadata)
        $license3 = License::for($testUser)
            ->product('enterprise')
            ->seats(10)
            ->expiresInDays(365)
            ->create();
        $demoKeys['enterprise-unused'] = $license3->key;
        $license3->update(['metadata' => ['plan' => 'annual', 'features' => ['api', 'support', 'sso']]]);

        // 4. Expired license (create then backdate)
        $license4 = License::for($users->skip(1)->first())
            ->product('starter')
            ->seats(1)
            ->expiresInDays(365)
            ->create();
        $license4->update(['expires_at' => now()->subDays(30)]);

        // 5. Revoked license
        $license5 = License::for($users->skip(1)->first())
            ->product('pro')
            ->seats(3)
            ->expiresInDays(365)
            ->create();
        $license5->update(['revoked_at' => now()]);

        // 6. Active license for another user
        $license6 = License::for($users->skip(2)->first())
            ->product('pro')
            ->seats(1)
            ->expiresInDays(90)
            ->create();
        License::activate($license6->key, 'app-instance-xyz');

        // Store demo keys for reference (e.g. in storage for devs to check)
        $keysPath = storage_path('app/demo_license_keys.json');
        file_put_contents($keysPath, json_encode([
            'description' => 'Demo license keys created by LicenseSeeder. Use these to test activation/validation.',
            'keys' => $demoKeys,
            'note' => 'Keys are only stored here for demo purposes. In production, transmit keys securely to users once.',
        ], JSON_PRETTY_PRINT));
    }
}

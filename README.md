# Laravel Licensing Starter

A starter kit demonstrating [devravik/laravel-licensing](https://github.com/devravik/laravel-licensing) v1.1.0 - a Laravel package for generating, managing, activating, and validating software licenses.

This project combines Laravel Breeze (authentication) with a full license management dashboard so you can see the complete workflow in action.

## What's New in v1.1.0

This starter kit showcases the new features introduced in `devravik/laravel-licensing` v1.1.0:

- **Ed25519 Signature-Based License Verification** - Optional cryptographic signature-based license generation and verification
- **License Management Methods** - `License::list()` for filtering and pagination, `License::getStatistics()` for comprehensive statistics
- **Deactivate Method** - `License::deactivate()` to remove activation bindings and free seats
- **Enhanced Filtering** - Filter licenses by status (active, expired, revoked) in addition to product
- **Statistics Dashboard** - View detailed license and activation statistics using the new `getStatistics()` method

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm
- SQLite, MySQL, or PostgreSQL (with appropriate PHP extensions)

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install && npm run build
```

## Running the Application

```bash
php artisan serve
```

Visit `http://localhost:8000` and log in with:

- **Email:** `test@example.com`
- **Password:** `password`

## Features

- **User Management** - List, create, edit users; assign licenses to any user
- **Dashboard** - Overview of license stats (total, active, expired/revoked) and your recent licenses
- **License List** - View all licenses with product, owner, seats, activations, status, and expiry
  - Filter by product and status (active, expired, revoked) using v1.1.0 `License::list()` method
  - Pagination support
  - Statistics cards showing totals, active licenses, seats, and activations
- **Create License** - Assign to any user; add custom metadata (JSON); copy the raw key once
- **License Detail** - View license/activation metadata, activate with binding + metadata, revoke, deactivate bindings, test validation
- **Activate** - Bind a license key to a domain, machine ID, or custom identifier; optional activation metadata
- **Deactivate** - Remove activation bindings to free up seats (v1.1.0 feature)
- **Statistics** - Comprehensive license and activation statistics using `License::getStatistics()` (v1.1.0 feature)
- **Validate API** - Returns license data including custom metadata
- **Activate API** - JSON endpoint accepting key, binding, and optional metadata

## Demo Data

After running `php artisan db:seed`, the database includes:

- **Test User** - `test@example.com` / `password`
- **Demo licenses** - Active, expired, revoked, and seat-limited examples
- **Demo keys** - Stored in `storage/app/demo_license_keys.json` for testing activation/validation

## Package Usage Examples

This starter demonstrates how to use the package:

### Create a license

```php
use DevRavik\LaravelLicensing\Facades\License;

$license = License::for($user)
    ->product('pro')
    ->seats(5)
    ->expiresInDays(365)
    ->create();

$rawKey = $license->key; // Available only once - transmit to user securely
```

### Activate

```php
License::activate($rawKey, 'domain.example.com');
```

### Validate

```php
$license = License::validate($rawKey);
```

### Revoke

```php
License::revoke($rawKey);
```

### Deactivate (v1.1.0)

```php
License::deactivate($rawKey, 'domain.example.com');
```

### List Licenses with Filtering (v1.1.0)

```php
// Get all active licenses for a product
$licenses = License::list([
    'product' => 'pro',
    'status' => 'active',
    'per_page' => 15
]);

// Returns paginated or collection based on per_page setting
```

### Get Statistics (v1.1.0)

```php
// Get statistics for all licenses
$stats = License::getStatistics();

// Get statistics for a specific product
$stats = License::getStatistics('pro');

// Returns array with:
// - total_licenses, active_licenses, expired_licenses, revoked_licenses
// - total_seats, used_seats, available_seats
// - total_activations
```

## API Endpoints

### Validate License (POST `/licenses/validate`)

Request (JSON):
```json
{ "key": "your-license-key" }
```

Response:
```json
{
  "valid": true,
  "product": "pro",
  "seats": 5,
  "expires_at": "2025-12-31T23:59:59.000000Z",
  "license_metadata": { "plan": "annual", "features": ["api"] }
}
```

**Note:** `license_metadata` contains the metadata set during license creation (e.g., plan type, features, custom data).

### Activate License (POST `/licenses/activate-api`)

Request (JSON):
```json
{
  "key": "your-license-key",
  "binding": "domain.example.com",
  "metadata": { "ip": "1.2.3.4", "machine_id": "abc-123" }
}
```

**Note:** The `metadata` field in the request is optional and will be stored as activation metadata (specific to this activation instance).

Response:
```json
{
  "activated": true,
  "binding": "domain.example.com",
  "activation_metadata": { "ip": "1.2.3.4", "machine_id": "abc-123" },
  "license_metadata": { "plan": "annual", "features": ["api"] }
}
```

**Note:** 
- `activation_metadata` contains metadata sent with the activation request (e.g., IP, machine info)
- `license_metadata` contains the metadata set during license creation (returned from the license)

---

## Maintainer

**Ravi K Gupta**

- **Website**: [devravik.github.io](https://devravik.github.io/)
- **Email**: `dev.ravikgupt@gmail.com`
- **LinkedIn**: [linkedin.com/in/ravi-k-dev](https://www.linkedin.com/in/ravi-k-dev)
- **GitHub**: [github.com/devravik](https://github.com/devravik)

---

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

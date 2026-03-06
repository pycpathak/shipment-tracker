# Shipment Tracker (Laravel)

## Requirements
- PHP 8.1+
- Laravel 12
- Composer
- MySQL
- Node/npm (optional for building assets)

## Setup
1. Clone repo
2. `composer install`
3. copy `.env.example` to `.env` and update DB settings
4. `php artisan key:generate`
5. `php artisan migrate --seed`
6. `php artisan serve` and visit http://127.0.0.1:8000/shipments

## Features implemented (assessment)
- /shipments — list shipments with pagination and search by tracking number or receiver.
- /shipments/{id} — details and status timeline
- Database: shipments & status_logs tables
- Server-side rendering via Blade

# SmartLand Hub - Land Selling Website

Dynamic land selling website built with Laravel, including a full admin panel, location-based filtering, and database-driven site settings.

## Features Implemented

- Frontend pages: Home, About, Land Listings, Contact
- Mandatory filter logic:
  - Filter lands by `State`
  - Filter districts dynamically based on selected state
  - Filter lands by selected district
- Dynamic land management:
  - Add/Edit/Delete lands
  - Price total + optional price per unit
  - Fixed/Negotiable price mode
  - Status: Available / Sold
  - Multiple image uploads
- Dynamic website settings:
  - Website name, logo, theme colors
  - Banner image and editable page content text
  - Dynamic state/district management
- Inquiry system:
  - Contact + listing inquiry forms
  - Stored in database
  - Viewable in admin panel

## Tech Stack

- Laravel 12
- Blade + Bootstrap 5
- SQLite (default)

## Setup

```bash
composer install --no-dev --prefer-dist
touch database/database.sqlite
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Open: [http://127.0.0.1:8000](http://127.0.0.1:8000)

## Admin Login

- URL: `/admin/login`
- Email: `admin@landsite.com`
- Password: `admin12345`

You can change these in `.env`:

```env
ADMIN_EMAIL=admin@landsite.com
ADMIN_PASSWORD=admin12345
```

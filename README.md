# Donor Resource Management System (DRMS)

A Laravel 10 web application that manages donors, payments, student admissions, staff and expenses in one place.

![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white) ![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white) ![Excel](https://img.shields.io/badge/Export-Excel-217346)

## Features

- Dashboard with donor and student counts, monthly income and the five latest payments
- Donor records with filters by date range and donor type, including total donations and last payment date
- Payments with method, transaction ID and invoice ID
- Student admissions with photo and certificate upload, plus stationery entries
- Staff and expense records with filters
- Excel export for donors, admissions, staff and expenses
- Session-based login that protects all management pages

## How it works

1. The `isLoggedIn` middleware guards every page except the login.
2. `routes/web.php` maps each action to `DonnorController`.
3. The controller validates form input, queries the database with Laravel's query builder and returns Blade views. The donor filter returns JSON.
4. Export classes create the Excel files with `maatwebsite/excel`.

## Tech stack

| Area | Technology |
|---|---|
| Backend | PHP 8.1+, Laravel 10 |
| Views | Blade |
| Excel export | maatwebsite/excel 3.1 |

## Getting started

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Set your database connection in `.env`. The migrations in this repository cover only the Laravel default tables, so the application tables (such as `admin`, `donnor`, `payment`, `admission`, `staff` and `expense`) must be created separately.

## Planned improvements

- Password hashing for admin accounts
- Migrations for the application tables
- Delete actions through POST or DELETE requests instead of links

## Author

**Malik Mohsin Azhar** ([GitHub](https://github.com/Mohsin-Azhar024))

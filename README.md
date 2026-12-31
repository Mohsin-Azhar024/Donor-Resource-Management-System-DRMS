# Donor and Resource Management System (DRMS)

![DRMS project picture with Malik Mohsin Azhar](Gemini_Generated_Image_a8c5b3cdb15365ca.jpeg)

A Laravel web application for charities. It keeps donors, payments, student admissions, staff and expenses in one place.

**[Open the live demo](https://drms-demo-scom.onrender.com)** and sign in with `demo` / `demo1234`. The free server sleeps when unused, so the first page can take about a minute to load.

![Dashboard with key numbers and a chart of donations and expenses](docs/screenshots/dashboard.png)

> All names and numbers in the screenshots and the demo are invented.

## Features

- **Dashboard** with key numbers and donations compared with expenses for the last six months
- **Donors and payments:** search, sorting, filters by date and type, payment confirmation by email
- **Student admissions:** family and school details, pictures, stationery, monthly report by email
- **Staff and expenses:** money received and spent per person
- **Export** of donors, admissions, staff and expenses to XLSX, XLS or CSV
- **Responsive design:** tables turn into cards on small screens
- **Sign-in** with hashed passwords and a limit on login attempts

| Donors | Admissions |
| --- | --- |
| ![Donor list with filters](docs/screenshots/donors.png) | ![Admission list](docs/screenshots/admissions.png) |

| Sign in | On a phone |
| --- | --- |
| ![Sign-in page](docs/screenshots/login.png) | <img src="docs/screenshots/mobile-dashboard.png" alt="Dashboard on a phone" width="240"> <img src="docs/screenshots/mobile-donors.png" alt="Donor cards on a phone" width="240"> |

## Tech stack

PHP 8.1+, Laravel 10, Blade components, MySQL, Laravel Excel, jQuery, DataTables, PHPUnit, Docker (for the demo)

## Run it locally

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set the database and mail values in `.env`, then create the tables:

```bash
php artisan migrate
```

**Try it with invented data** (only on an empty database; sign in with `demo` / `demo1234`):

```bash
php artisan db:seed --class=DemoSeeder
php artisan serve
```

**For real use**, do not run the demo seeder. Add your own account to the `admin` table, then hash its password:

```bash
php artisan admin:hash-passwords
```

Never commit `.env`, uploaded pictures or real records.

## Live demo

`Dockerfile` and `render.yaml` start a public demo with invented data:

- Every visitor works in a private copy of the database, so nobody sees what others type.
- Copies are deleted after two hours or when the server restarts.
- File uploads and emails are switched off, and people appear as initials.

## Tests

```bash
php artisan test
```

The tests cover sign-in, every page, all create, change and delete actions, filters, exports, emails and the demo mode.

## Known limitations

- There is one administrator role, without separate permissions.
- Uploaded pictures are stored in a public folder. Move them to private storage before using the system with real people.
- Staff are linked to payments and expenses by name, so two people with the same name are counted together.

## Third-party software

See [`public/vendor-assets/LICENSES.txt`](public/vendor-assets/LICENSES.txt) for the bundled fonts, icons and libraries.

## Author

**Malik Mohsin Azhar** ([GitHub](https://github.com/Mohsin-Azhar024))

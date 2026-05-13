# BridgeX

BridgeX is a Laravel monolith that connects startups and corporates for collaboration, partnership discovery, and project opportunities.

## Stack

- Laravel 13
- Blade templates
- Tailwind CSS 4
- MongoDB via `mongodb/laravel-mongodb`
- Session-based authentication
- Repository and service layers for business logic and database abstraction

## Local Requirements

Laravel 13 requires PHP 8.3 or newer. This workspace currently has PHP 8.2.12, so dependencies were not installed here. After upgrading PHP and enabling the MongoDB PHP extension, run:

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run dev
php artisan serve
```

The default MongoDB settings are in `.env.example`:

```env
DB_CONNECTION=mongodb
MONGODB_URI="mongodb://localhost:27017"
MONGODB_DATABASE=bridgex
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
CACHE_STORE=file
```

## Demo Accounts

All seeded accounts use the password `password`.

| Role | Email | Login Route |
| --- | --- | --- |
| Startup | startup@bridgex.test | `/login` |
| Pending Startup | pending-startup@bridgex.test | `/login` |
| Corporate | corporate@bridgex.test | `/login` |
| Admin | admin@bridgex.test | `/admin/login` |
| Super Admin | super@bridgex.test | `/admin/login` |
| Employee | employee@bridgex.test | `/admin/login` |

## Architecture

```text
app/
  Enums/                 Role and status enums
  Http/
    Controllers/         Public, auth, dashboard, corporate discovery controllers
    Middleware/          RBAC middleware
    Requests/            Form request validation
  Models/                MongoDB-compatible domain models
  Policies/              Authorization rules
  Repositories/          MongoDB query abstraction
  Services/              Auth, dashboards, profile updates, collaboration flow
database/
  migrations/            MongoDB collection and index definitions
  seeders/               Production-like sample data
resources/
  views/                 Tailwind Blade UI for public pages, auth, and dashboards
routes/
  web.php                Public routes, auth routes, role dashboard routes
```

## Security Notes

- Startup and corporate users authenticate through `/login`.
- Admin, super admin, and employee users authenticate through `/admin/login`.
- Role checks are enforced with the `role` route middleware.
- Form requests validate every write path.
- Role assignment is limited to super admins and blocks self-role changes.
- Passwords use Laravel's hashed cast and `Hash::check` during login.
- CSRF protection is active on all POST, PUT, and PATCH forms.

## MongoDB Collections

- `users`
- `startups`
- `corporates`
- `collaborations`
- `requests`

Indexes are created for email uniqueness, role lookups, approval status, industry filters, funding-stage filters, search keywords, and collaboration request lookups.

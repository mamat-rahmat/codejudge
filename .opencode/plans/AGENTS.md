# AGENTS.md — Online Judge Project

## Commands

```bash
# Development server (runs artisan serve + queue + logs + vite)
composer dev

# Run tests
composer test

# Run a single test file
php artisan test --filter=SomeTest

# Lint
./vendor/bin/pint

# Queue worker (for judging submissions)
php artisan queue:listen --tries=1 --timeout=0

# Build assets
npm run build
```

## Conventions

- **PHP**: Laravel 13 conventions, typed properties, readonly where applicable
- **Controllers**: Single action or resource controllers. Keep thin — logic in Services.
- **Services**: `app/Services/` — judge, sandbox, and scoring logic
- **Enums**: PHP 8.1+ native enums in `app/Enums/`
- **Models**: Use `#[Fillable]`, `#[Hidden]`, `#[Cast]` attributes (Laravel 13 style)
- **Migrations**: Each table gets its own migration. Use foreign key constraints.
- **Views**: Blade with Tailwind CSS v4. Admin views under `resources/views/admin/`.
- **Routes**: `web.php` for public/auth, admin routes under `Route::prefix('admin')` with `can:admin` middleware
- **Testing**: PHPUnit, Feature tests for controllers, Unit tests for services
- **Frontend**: Monaco Editor for code input, Tailwind for styling, Vite for bundling
- **Database**: SQLite for development
- **Queue**: Database driver for async judging
- **Namespaces**: `App\Models\`, `App\Http\Controllers\`, `App\Services\`, `App\Enums\`, `App\Jobs\`

# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel 12 canteen management application with a SQLite database. The application manages canteens (jídelny), meals (jídla), and menus (jídelníčky) with full CRUD operations.

## Database Architecture

The application uses three main models with the following relationships:

- **Canteen** (jídelna): Has many menus
- **Meal** (jídlo): Has many menus
- **Menu** (jídelníček): Belongs to a canteen and a meal, represents a meal offered at a canteen on a specific date

The Menu model acts as a pivot/junction table connecting canteens to meals with an additional `date` field.

## Development Commands

### Local Development (without Docker)

```bash
# Initial setup
make init                 # Installs dependencies, creates .env, runs migrations

# Start development servers (Laravel + Vite with hot reload)
make dev                  # Runs php artisan serve + npm run dev concurrently

# Or use Composer scripts
composer dev              # Same as make dev, includes queue listener and pail logs
```

### Docker Development

```bash
# Initial setup (one command does everything)
make docker-init          # Installs deps, builds image, starts containers, runs migrations
                          # App runs at http://localhost:8000

# Development with hot reload
make docker-dev           # App at http://localhost:8001, Vite at http://localhost:5173

# Other Docker commands
make docker-up            # Start production containers
make docker-down          # Stop containers
make docker-logs          # View container logs
make docker-shell         # Open shell in app container
make docker-composer CMD="install"  # Run Composer commands
make docker-npm CMD="install"       # Run NPM commands
```

### Database Commands

```bash
php artisan migrate              # Run migrations
php artisan migrate:fresh --seed # Reset and seed database
make seed                        # Seed database with test data
make fresh                       # Reset and seed database
```

### Asset Building

```bash
npm run dev      # Start Vite dev server with hot reload
npm run build    # Build production assets
make build       # Same as npm run build
```

### Testing

```bash
php artisan test              # Run all tests
composer test                 # Clear config and run tests
php artisan test --filter=TestName  # Run specific test
```

### Code Quality

```bash
vendor/bin/pint              # Run Laravel Pint (code formatter)
vendor/bin/pint --test       # Check code style without fixing
```

### Other Utilities

```bash
php artisan tinker           # Interactive REPL
php artisan pail             # Real-time log viewer
make clean                   # Clear all caches
make help                    # Show all available Make commands
```

## Frontend Stack

- **Tailwind CSS 4.0** (via Vite plugin)
- **Vite 7.0** for asset bundling and hot module replacement
- Entry points: `resources/css/app.css` and `resources/js/app.js`
- Blade templates in `resources/views/`

## RendezesService (Sorting Service)

The `App\Services\RendezesService` is a utility service for handling sorting logic across the application. It contains Hungarian variable names and comments (intentional for workshop purposes).

Key methods:
- `getRendezesiParameterek()`: Validates and retrieves sorting parameters from request
- `rendezesAlkalmazasa()`: Applies sorting to query builder
- `rendezesAlkalmazasaModellSzabalyokkal()`: Model-specific sorting with hardcoded rules (anti-pattern example)

The service demonstrates both good practices (validation, reusability) and anti-patterns (hardcoded model logic) for educational purposes.

## Routes

All routes are defined in `routes/web.php`:
- Root redirects to `menus.index`
- Standard resource routes for canteens, meals, and menus

## Environment

- PHP 8.2+
- SQLite database (file: `database/database.sqlite`)
- Session and cache stored in database
- Mail driver set to `log` for development

# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Laravel 12 canteen management application with Blade templates and Tailwind CSS. Manages canteens, meals, and daily menus. Uses SQLite for storage.

## Development Environment

### Docker (Recommended)

Execute all commands inside containers using the Makefile:

```bash
# Initialize project in Docker
make docker-init

# Production build (http://localhost:8000)
make docker-up

# Development with hot reload (http://localhost:8001, Vite at http://localhost:5173)
make docker-dev

# Access container shell
make docker-shell

# Run Composer commands
make docker-composer CMD="install"

# Run NPM commands
make docker-npm CMD="install"

# Stop containers
make docker-down
```

### Local Development

```bash
# Initialize project
make init

# Run development servers (Laravel + Vite)
make dev          # or: composer dev

# Build production assets
make build        # or: npm run build

# Database operations
make seed         # Seed database
make fresh        # Reset and seed database

# Clear caches
make clean
```

## Testing

```bash
# Run all tests
composer test
# or: php artisan test

# Run specific test file
php artisan test tests/Feature/CanteenTest.php

# Run specific test method
php artisan test --filter test_method_name
```

## Application Architecture

### Core Domain Models

Three main entities with simple relationships:

- **Canteen**: Dining facilities (hasMany Menu)
- **Meal**: Food items (hasMany Menu)
- **Menu**: Junction table linking canteen + meal + date (belongsTo Canteen, belongsTo Meal)

Models located in `app/Models/`, using standard Eloquent conventions.

### Controllers

Resource controllers following Laravel conventions in `app/Http/Controllers/`:
- `CanteenController`
- `MealController`
- `MenuController`

All registered as resource routes in `routes/web.php`.

### Services

**RendezesService** (`app/Services/RendezesService.php`): Sorting/ordering utility service with Hungarian variable names. Contains both good patterns (validation, reusable methods) and anti-patterns (hardcoded model-specific logic in `rendezesAlkalmazasaModellSzabalyokkal`).

### Views

Blade templates in `resources/views/` organized by resource:
- `canteens/` - Canteen CRUD views
- `meals/` - Meal CRUD views
- `menus/` - Menu CRUD views
- `layouts/app.blade.php` - Main layout

Using Tailwind CSS 4.0 for styling.

### Frontend Build

- **Vite** for asset bundling
- **Tailwind CSS 4.0** via `@tailwindcss/vite` plugin
- Entry points: `resources/css/app.css`, `resources/js/app.js`
- HMR configured for Docker (host: 0.0.0.0, port: 5173)

### Database

- SQLite database: `database/database.sqlite`
- Migrations in `database/migrations/`
- Standard Laravel timestamps on all models

## Important Conventions

- PSR-12 code style for PHP
- Use `php artisan pint` for code formatting
- Strict typing preferred (PHP 8.2+)
- Follow Laravel 12 conventions and best practices
- Some Hungarian naming in RendezesService (legacy code)

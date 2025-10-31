# PHP Skeleton (Native OOP)

A minimal, dependency-free PHP project skeleton using Composer autoload and a few core services:

- Configuration loader (`config/*.php`) with dot-notation access
- Simple file logger with levels and size-based rotation
- Centralized error/exception handling
- Lightweight container for shared services

## Requirements
- PHP 8.0+
- Composer

## Getting Started

1. Install Composer autoload files:

```bash
composer install
composer dump-autoload
```

2. Run the built-in PHP dev server:

```bash
php -S localhost:8000 -t public
```

3. Visit:

```
http://localhost:8000
```

## Project Structure

```
├─ bootstrap/
│  └─ app.php               # Bootstraps container and core services
├─ config/
│  └─ app.php               # Core settings (env, debug, timezone, logging)
├─ logs/                    # Log files (git-ignored)
├─ public/
│  └─ index.php             # Front controller / entry point
├─ src/
│  ├─ Core/
│  │  ├─ App.php
│  │  ├─ Config.php
│  │  ├─ Container.php
│  │  ├─ ErrorHandler.php
│  │  └─ Logger.php
│  └─ Support/
│     └─ Path.php
├─ composer.json
└─ README.md
```

## Configuration

- Base config lives in `config/app.php`.
- Environment variables can override config via `$_ENV`/`getenv()`; you can extend `Config` to load `.env` if desired.

## Logging

Logs go to `logs/app.log` by default. Rotation occurs when size exceeds the configured `max_bytes`.

## Error Handling

- In `debug` mode: detailed error messages in browser/CLI.
- In production: friendly message; full details logged.

## Notes

- This skeleton avoids external runtime dependencies and frameworks.
- Extend `src/` with your domains, services, and controllers as needed.

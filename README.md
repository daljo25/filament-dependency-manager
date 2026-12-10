# Filament Dependency Manager

<img src="art/Filament-Dependency-Manager.webp" alt="Filament Dependency Manager" class="filament-hidden">

[![Latest Version on Packagist](https://img.shields.io/packagist/v/daljo25/filament-dependency-manager.svg?style=flat-square)](https://packagist.org/packages/daljo25/filament-dependency-manager)
[![Total Downloads](https://img.shields.io/packagist/dt/daljo25/filament-dependency-manager.svg?style=flat-square)](https://packagist.org/packages/daljo25/filament-dependency-manager)

A powerful Filament plugin to monitor outdated **Composer** and **NPM** dependencies directly from your admin panel using native Filament tables.

---

## Table of Contents

- [Features](#features)
- [Screenshots](#screenshots)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Configuration](#configuration)
- [Environment Variables](#environment-variables)
- [Translations](#translations)
- [Testing](#testing)
- [License](#license)

---

## Features

- ⚡ **Zero Database**: Uses [Sushi](https://github.com/calebporzio/sushi) to provide a seamless Eloquent experience without migrations.
- 📦 **Composer Support**: View outdated packages, current vs latest versions, and release dates.
- 🟢 **NPM Support**: Monitor updates for `dependencies` and `devDependencies` (npm, pnpm, yarn and bun).
- 🔍 **Native Filament Tables**: Supports searching, sorting, and filtering out-of-the-box.
- 📋 **Quick Copy**: Copy update commands (composer require, npm install, etc.) with a single click.
- 🌍 **Multilingual**: Full support for English, Spanish and Italian.
- 🚀 **Performance**: Results are cached to ensure instant page loads.

---

## Screenshots

### Composer Dependencies
![Composer Screenshot](art/composer.webp)

### NPM Dependencies
![NPM Screenshot](art/npm.webp)

---

## Requirements

The plugin automatically adapts to your environment:

| Filament Version | PHP Version | Laravel Version | Branch / Tag |
|---|---|---|---|
| **Filament v5** | 8.4+ | 12.x, 13.x | `main` / `v5.x` |
| **Filament v4** | 8.2+ | 11.x, 12.x, 13.x | `4.x` |
| **Filament v3** | 8.1+ | 10.x, 11.x, 12.x | `3.x` |

The NPM manager runs the package manager available on the host, so use the
Node.js version your application already targets. **Node.js 24 (LTS) or 26 (LTS)**
is recommended.

---

## Installation

Install the package via Composer:

```bash
composer require daljo25/filament-dependency-manager

php artisan dependency-manager:install
```

The plugin will automatically install [Sushi](https://github.com/calebporzio/sushi) to handle in-memory data management.

---

## Usage

Register the plugin in your Filament Panel Provider (e.g., `AdminPanelProvider.php`):

```php
use Daljo25\FilamentDependencyManager\FilamentDependencyManagerPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugin(FilamentDependencyManagerPlugin::make());
}
```

---

## Configuration

You can publish the config file using:

```bash
php artisan vendor:publish --tag="dependency-manager-config"
```

### Environment Variables

If your server uses non-standard paths for binaries (like Laravel Herd or custom environments), define them in your `.env`:

| Variable | Default | Description |
|---|---|---|
| `DEPENDENCY_MANAGER_COMPOSER_BIN` | `null` | Full path to `composer` |
| `DEPENDENCY_MANAGER_PHP_BIN` | `null` | Full path to `php` |
| `DEPENDENCY_MANAGER_NPM_CLIENT` | `npm` | `npm`, `pnpm`, `yarn` or `bun` |
| `DEPENDENCY_MANAGER_NPM_BINARY` | `null` | Full path to `npm` / `pnpm` / `yarn` / `bun` |

**Example (macOS with Herd):**
```env
DEPENDENCY_MANAGER_COMPOSER_BIN=/Users/youruser/.config/herd-lite/bin/composer
DEPENDENCY_MANAGER_PHP_BIN=/Users/youruser/.config/herd-lite/bin/php
```

---

## Translations

Publish translations if you need to customize them:

```bash
php artisan vendor:publish --tag="filament-dependency-manager-translations"
```

Supported languages:
- 🇺🇸 English
- 🇪🇸 Spanish
- 🇮🇹 Italian

---

## Testing

```bash
composer test
```

---

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
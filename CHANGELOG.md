# Changelog

All notable changes to `filament-dependency-manager` will be documented in this file.

## v3.2.0 - 2026-12-10

### What's new

#### Italian translation

Thanks to @danielebarbaro, the plugin now ships Italian (`it`) next to English and Spanish (#11, #13).

This is the **Filament v3** line: PHP 8.1+ and Laravel 10/11/12.

## v4.2.0 - 2026-12-10

### What's new

#### Italian translation

Thanks to @danielebarbaro, the plugin now ships Italian (`it`) next to English and Spanish (#11).

This is the **Filament v4** line: PHP 8.2+ and Laravel 11/12/13.

## v5.2.0 - 2026-12-10

### What's new

#### Italian translation

Thanks to @danielebarbaro, the plugin now ships Italian (`it`) next to English and Spanish (#11, #12).

#### Translations workflow

- New test that fails when a locale is missing keys, adds unknown keys or leaves a value empty.
- New **Translation** issue template so native speakers can submit a translation without opening a pull request.
- `CONTRIBUTING.md` documents how to add a locale.

### Requirements

This release requires **PHP 8.4+** and supports **Laravel 12 and 13**. Laravel 11 is no longer supported on the `v5.x` line (whose releases are published from `5.x`).

### Tooling

- Tests run on PHP 8.4/8.5 against Laravel 12 and 13.
- PHPStan now runs on pull requests and is green again.
- Dev dependencies refreshed (Testbench 10/11, Pest 4/5, Larastan 3, Collision 8).

## v3.1.0 - 2026-10-13

### What's new

#### Bun support (closes #4)

The NPM manager now supports `bun` via `DEPENDENCY_MANAGER_NPM_CLIENT=bun`. Since `bun outdated` has no JSON output, the plugin runs `bunx npm outdated --json` under the hood, with a fallback that parses the native `bun outdated` table. The copy-command action suggests `bun add <pkg>@<version>`.

#### Security hardening

- All GitHub Actions pinned to full commit SHAs (Dependabot keeps them updated).
- Dependabot `cooldown` configured (7d default / 14d major / 7d minor / 3d patch) and `composer` ecosystem added.

#### Fixes

- Dependency type (dependencies vs devDependencies) now resolved from `package.json`.
- JSON parsing tolerates non-JSON noise on stdout.

For Filament v3 (branch `3.x`).

## v5.1.0 - 2026-10-13

### What's new

#### Bun support (closes #4)

The NPM manager now supports `bun` via `DEPENDENCY_MANAGER_NPM_CLIENT=bun`. Since `bun outdated` has no JSON output, the plugin runs `bunx npm outdated --json` under the hood, with a fallback that parses the native `bun outdated` table. The copy-command action suggests `bun add <pkg>@<version>`.

#### Security hardening

- All GitHub Actions pinned to full commit SHAs (Dependabot keeps them updated).
- Dependabot `cooldown` configured (7d default / 14d major / 7d minor / 3d patch) and `composer` ecosystem added.

#### Fixes

- Dependency type (dependencies vs devDependencies) now resolved from `package.json`.
- JSON parsing tolerates non-JSON noise on stdout.

## 1.0.0 - 202X-XX-XX

- initial release

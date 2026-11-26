# ichava/icon-sets-healthicons

[![Packagist](https://img.shields.io/packagist/v/ichava/icon-sets-healthicons)](https://packagist.org/packages/ichava/icon-sets-healthicons)
[![Tests](https://github.com/ichava/icon-sets-healthicons/actions/workflows/tests.yml/badge.svg)](https://github.com/ichava/icon-sets-healthicons/actions/workflows/tests.yml)
[![Static analysis](https://github.com/ichava/icon-sets-healthicons/actions/workflows/code-quality.yml/badge.svg)](https://github.com/ichava/icon-sets-healthicons/actions/workflows/code-quality.yml)
[![License MIT and CC0-1.0](https://img.shields.io/badge/license-MIT%20code%20%7C%20CC0--1.0%20icons-blue.svg)](ATTRIBUTION.md)

The licence badge names both licences: the package code is MIT and the icons are CC0-1.0 (see [License](#license)).

> Health Icons for the Ichava Laravel icon ecosystem: 2,128 SVGs across `outline` (776), `filled` (776), `outline-24px` (288) and `filled-24px` (288), in 21 categories, vendored from `healthicons`.

Requires [`ichava/core`](https://github.com/ichava/core) `^0.1` on PHP `^8.4.1 || ^8.5` and Laravel `^13`.

## Install

This pack requires [`ichava/core`](https://github.com/ichava/core) and nothing else. Nothing in the Ichava family is on Packagist yet, so the **application's** `composer.json` first names the repositories: core's [installation guide](https://github.com/ichava/core/blob/main/docs/installation.md#1-point-composer-at-the-repositories) holds the one block that lists them, core's dependencies included, and this pack's line in it is `https://github.com/ichava/icon-sets-healthicons`.

Then require the pack:

```bash
composer require ichava/icon-sets-healthicons
```

The service provider is discovered automatically. Core's [installation guide](https://github.com/ichava/core/blob/main/docs/installation.md) covers core's own setup.

## Quick start guide and usage

### Getting started

Seed the pack once after installing it, and again after upgrading it:

```bash
php artisan ichava::ichava-core.database seed --package=ichava/icon-sets-healthicons
```

The seed is not optional: until it runs the registry holds no rows for this pack and every lookup returns nothing. No configuration is needed; the defaults are merged without publishing anything.

### Usage

Icons are addressed as `ichava/icon-sets-healthicons::<variant>/<category>/<name>`. In Blade, through core's component:

```blade
<x-ichava::icon name="ichava/icon-sets-healthicons::outline/blood/blood-bag" class="w-6 h-6" />
```

Or from PHP, through core's helper:

```blade
{{ ichava('ichava/icon-sets-healthicons::filled/devices/stethoscope')->class('w-5 h-5') }}
```

See [Getting started](docs/getting-started.md) for the full walkthrough, and the [Documentation](#documentation) index below for everything else.

## <a name="documentation"></a>Documentation

The full documentation lives in this repository, under `docs/`, and is indexed below.

### This pack

- [Installation](docs/installation.md) — requirements, the repositories block, seeding
- [Getting started](docs/getting-started.md) — your first icon from this pack
- [Configuration](docs/configuration.md) — why there is no config file, and what is core's instead
- [Architecture](docs/architecture.md) — what it ships, its layout, and why it left icon-sets-extras
- [Release](docs/release.md) — how a version is cut, and when the core floor moves
- [Variants](docs/variants.md) — the 4 variants, the 21 categories, the `Variant` enum, and when to reach for which
- [Customisation](docs/customization.md) — sizing and colour
- [Attribution](docs/attribution.md) — upstream project, licence terms, and where the vendored version is recorded

### Shared across every pack

- [Use an icon pack](https://github.com/ichava/core/blob/main/docs/recipes/use-an-icon-pack.md) — addressing icons, in Blade and in PHP
- [Seed pack icons](https://github.com/ichava/core/blob/main/docs/recipes/seed-pack-icons.md) — the seeding pipeline and its options
- [Check pack updates](https://github.com/ichava/core/blob/main/docs/recipes/check-pack-updates.md) — the update checker and what its statuses mean

Its upstream is the npm package `healthicons`; run core's [check pack updates](https://github.com/ichava/core/blob/main/docs/recipes/check-pack-updates.md) recipe to see whether a newer release exists.

## Contributing & security

See [CONTRIBUTING.md](CONTRIBUTING.md). Report vulnerabilities privately through [security policy](https://github.com/ichava/icon-sets-healthicons/security/policy) — never in a public issue.

## License

Two licences apply, split by file. The package code is **MIT**, © Simtabi LLC, and the root [LICENSE](LICENSE) is that MIT text. The icons are [Health Icons](https://healthicons.org), by Resolve to Save Lives and the Health Icons contributors, dedicated to the public domain under **CC0 1.0 Universal**; upstream's licence text is `resources/assets/svg/licenses/healthicons/LICENSE`.

Simtabi LLC claims no authorship of the icons. The terms, what was changed and an optional credit line are in [ATTRIBUTION.md](ATTRIBUTION.md), which ships with the package.

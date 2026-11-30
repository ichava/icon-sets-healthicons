# Changelog

All notable changes to `ichava/icon-sets-healthicons` follow [Keep a Changelog](https://keepachangelog.com/en/1.0.0/) and [Semantic Versioning](https://semver.org/).

## [Unreleased]

## [0.1.0] - 2026-11-30

First release of `ichava/icon-sets-healthicons`. Health Icons moved here from `ichava/icon-sets-extras` (owner, 2026-11-26), as OpenMoji left the emoji pack: forward only, with no alias.

### Added

- **2,128 Health Icons SVGs** from the `healthicons` npm package `3.1.0` (resolvetosavelives/healthicons tag `v3.1.0`, directory `public/icons/svg`), in 4 variants: `outline` (776), `filled` (776), `outline-24px` (288) and `filled-24px` (288). Upstream's 21 categories stay folders inside each variant, so an icon is addressed as `<variant>/<category>/<name>` (`outline/blood/blood-bag`), and `config.json` declares them so core reads the category segment. Every file went through icon-sets-sync's SVG sanitiser. Names are slugged (`blood-a_n` is `blood-a-n`), and `typography/!` is `exclamation-point`, its upstream title.
- **The 1,552 icons icon-sets-extras shipped are here byte for byte**, at new paths: `health-icons/blood-bag-outline` is now `outline/blood/blood-bag`, and `health-icons/-filled` (the old `!`) is `filled/typography/exclamation-point`. The 576 at 24 px are new to the ecosystem.
- **`Variant` and `Category` enums.** `Variant` is the addressing axis core reads; `Category` names the 21 folders, and the `categories` labels in `resources/lang/en/icons.php` are held to it.
- **Licensing kept apart.** `LICENSE` is the MIT licence for the package code; the icons are CC0-1.0, with upstream's licence text (icons CC0, healthicons.org website code MIT) at `resources/assets/svg/licenses/healthicons/LICENSE` and the terms in `ATTRIBUTION.md`. `config.json` records the SPDX id, the SHA-256 and the date it was checked, and `AttributionTest` fails if the shipped text stops matching that hash.
- **Upstream sync.** `.github/workflows/sync-upstream.yml` calls icon-sets-sync's reusable `sync-pack.yml`; the recipe is `config/icon-sets-healthicons.json` there.
- **Tests:** the provider boots and registers the pack; the per-variant counts, the category folders and their labels, both enums and the SVG kind are pinned; an icon renders by variant, category and name; no SVG carries stray text; and the sibling, attribution, docs-shape, personal-contact, PHPStan-level, release-version, workflow-permission and sync-caller guards the other packs carry.

### Changed

- The README no longer shows a Packagist version badge. Packagist has no `ichava/icon-sets-healthicons`, so the badge rendered as "invalid" and claimed an install path that does not exist; a line under the badges says installs come from the GitHub tags.


# Attribution and licence

*Reference.*

## Upstream

[Health Icons](https://healthicons.org) is made by Resolve to Save Lives and the Health Icons contributors. Source: [github.com/resolvetosavelives/healthicons](https://github.com/resolvetosavelives/healthicons).

## Licence

The icons and this package are owned separately:

- **The icons** are dedicated to the public domain under [CC0 1.0 Universal](https://github.com/resolvetosavelives/healthicons/blob/v3.1.0/LICENSE). Simtabi LLC redistributes them and claims no authorship of them.
- **This package's code** (provider, enums, component, configuration) is © Simtabi LLC, [MIT](../LICENSE).

Upstream's one `LICENSE` covers two parts: the icons (CC0) and the healthicons.org website code (MIT). Only the icons are vendored here. CC0 allows any use, modification and redistribution with no condition attached. The upstream licence text ships under `resources/assets/svg/licenses/healthicons/`, and [`ATTRIBUTION.md`](../ATTRIBUTION.md) at the package root repeats the terms and what was changed. Both ship in the dist archive (`docs/` does not).

## Credit

No credit is required, and upstream says so. One is welcome on a "credits" or "about" page:

> Icons from [Health Icons](https://healthicons.org) by Resolve to Save Lives and contributors (CC0).

## Updating from upstream

Asset refreshes run **maintainer-side** via
[`ichava/icon-sets-sync`](https://github.com/ichava/icon-sets-sync). End users **don't** refresh
locally -- `vendor/` is regenerated on every `composer install`, so any local change is discarded.
Run `php artisan ichava::ichava-core.check-updates --package=ichava/icon-sets-healthicons` to see whether a new upstream
version is available.

## See also

- [Health Icons](https://healthicons.org)
- [Source repository](https://github.com/resolvetosavelives/healthicons)

---

[← Docs index](../README.md#documentation)

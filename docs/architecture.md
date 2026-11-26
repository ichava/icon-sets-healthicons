# Architecture

*Explanation.* What this pack is, what it delegates, and why it is shaped that way.

## What it ships

2,128 SVGs in 4 variants, with upstream's 21 categories kept as folders inside each -- see
[Variants](variants.md). Counted from the tracked files rather than quoted from prose:

```bash
git ls-tree -r --name-only origin/main -- resources/assets/svg/files | grep -c '\.svg$'
```

Besides the assets it ships a provider, a constants class, an enum for its addressing axis
(`Variant`), an enum naming its categories (`Category`), and a Blade component extending core's.
That is the whole surface.

## Why every style, and why categories stay folders

Health Icons publishes four styles: `outline` and `filled` at 48 px (776 icons each), and 288 of
them redrawn at 24 px in both styles. The pack keeps all four, because the 24 px redraws are
separate drawings rather than scaled copies, and an application that renders small icons wants
them. Measured on 2026-11-26: 2,128 SVGs, 9.3 MB on disk, well inside the pack plan's caps of
150 MB and 30,000 SVGs.

Upstream files each icon under one of 21 categories (`blood`, `devices`, `ppe` ...). The pack
keeps that folder inside each variant, `files/<variant>/<category>/<name>.svg`, so the category
is part of the address and names never have to be made unique across categories. `config.json`
declares the 21 categories, which is what makes core read the category segment of a path.

## Why it is its own pack

Until 2026-11-26 the 48 px styles shipped as one set of `ichava/icon-sets-extras`, flattened to
`<name>-outline` and `<name>-filled` in a single folder. They moved here, forward only, as
OpenMoji left the emoji pack: an application that wants Health Icons no longer installs the
other nineteen sets, and the pack can keep upstream's categories and 24 px redraws. Ids under
`ichava/icon-sets-extras::health-icons/...` do not resolve any more; hosts re-seed.

## It depends on core, and core does not depend on it

The pack registers its icon directory with core's `IconRegistry` during `bootingPackage()`, after
core's singletons are bound. Core discovers installed packs at runtime. It has no list of them, so a
pack is added by installing it and removed by removing it.

## It requires `ichava/core` only

`composer.json` requires `php` and `ichava/core`, and nothing under `src/` names a class from any
other `Simtabi\Laranail` namespace. The provider extends core's `IconPackServiceProvider` and declares
its constants class and its component class; core writes the `laranail/package-tools` signature, so
the `laranail/*` packages reach this pack only through core. The composer `type` is
`ichava-icon-set`, which is how core's pack discovery finds it. `tests/Unit/CoreOnlyDependencyTest.php`
fails if any of that changes.

## Upstream

Its upstream is the npm package `healthicons` `3.1.0`, which is resolvetosavelives/healthicons tag
`v3.1.0`, directory `public/icons/svg`. The version these SVGs came from is recorded in
`resources/assets/svg/config.json` under `upstream.current_version`, and the licence text's SHA-256
under `license.sha256`, rather than written out here, so the two cannot drift.

## See also

- [Core architecture](https://github.com/ichava/core/blob/main/docs/architecture.md) -- topology, boot order, the registry
- [Attribution](attribution.md) -- the upstream project and its licence
- [Release](release.md)

---

[← Docs index](../README.md#documentation)

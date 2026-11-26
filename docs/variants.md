# Variants

*Reference.* The 4 variants and 21 categories of `ichava/icon-sets-healthicons`, and how to address them.

`ichava/icon-sets-healthicons` ships **2,128 icons across 4 variants**. Each variant is a folder under `resources/assets/svg/files/`, and inside it each icon sits in its upstream category folder, so an icon path is `<variant>/<category>/<name>`.

| Variant | Path | Icons | Style |
|---|---|---:|---|
| `outline` | `outline/<category>/<name>` | 776 | Outline, drawn on the 48 px grid |
| `filled` | `filled/<category>/<name>` | 776 | Filled, drawn on the 48 px grid |
| `outline-24px` | `outline-24px/<category>/<name>` | 288 | Outline, redrawn for 24 px where upstream ships one |
| `filled-24px` | `filled-24px/<category>/<name>` | 288 | Filled, redrawn for 24 px where upstream ships one |

The default variant is `outline`. Always include the variant and the category in the icon path: `ichava/icon-sets-healthicons::outline/blood/blood-bag`.

## Categories

`blood`, `body`, `conditions`, `contraceptives`, `devices`, `diagnostics`, `emotions`, `exercise`, `graphs`, `medications`, `nutrition`, `objects`, `people`, `places`, `ppe`, `shapes`, `specialties`, `symbols`, `typography`, `vehicles` and `zoonoses`. The 24 px variants have no `shapes`, `specialties` or `typography` folder, because upstream redrew none of those icons.

## Examples

```blade
<x-ichava::icon name="ichava/icon-sets-healthicons::outline/blood/blood-bag" class="w-6 h-6" />
<x-ichava::icon name="ichava/icon-sets-healthicons::filled-24px/devices/stethoscope" class="w-6 h-6" />
```

## Enums (PHP)

```php
use Simtabi\Laranail\Ichava\IconSetsHealthicons\Enums\Category;
use Simtabi\Laranail\Ichava\IconSetsHealthicons\Enums\Variant;

Variant::OUTLINE->value;        // 'outline'
Variant::FILLED_24PX->value;    // 'filled-24px'
Variant::default();             // Variant::OUTLINE
Category::DEVICES->value;       // 'devices'
```

`Variant` implements `IconSetVariantInterface` from core, so it works wherever core's registry expects a variant. `Category` is a plain backed enum naming the folders.

## Which to reach for

`outline` and `filled` cover every icon. Use the 24 px variants for icons drawn at 24 px or smaller, where they exist: they are redrawn for that grid rather than scaled down.

## See also

- [Customisation](customization.md), colour and size
- [Icon path format](https://github.com/ichava/core/blob/main/docs/tools/icon-path-format.md)

---

[← Docs index](../README.md#documentation)

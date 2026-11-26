# Customisation

*How-to guide.* Colour and size for this pack's icons.

## Colour

Each SVG has a square `viewBox` (`0 0 48 48`, or `0 0 24 24` in the 24 px variants) and paints with `currentColor`, so it follows the text colour.

```blade
<x-ichava::icon name="ichava/icon-sets-healthicons::outline/blood/blood-bag" class="w-6 h-6 text-red-500" />
```

With the fluent helper:

```blade
{{ ichava('ichava/icon-sets-healthicons::outline/blood/blood-bag')->class('w-6 h-6 text-gray-700') }}
```

## Size

The SVGs scale from their `viewBox`. Use any width and height utility:

```blade
<x-ichava::icon name="ichava/icon-sets-healthicons::outline/blood/blood-bag" class="w-4 h-4" />
<x-ichava::icon name="ichava/icon-sets-healthicons::outline/blood/blood-bag" class="w-12 h-12" />
```

## Accessibility

Add `aria-label` for icons that carry meaning (no adjacent text label):

```blade
<x-ichava::icon name="ichava/icon-sets-healthicons::outline/blood/blood-bag" aria-label="Blood bag" class="w-5 h-5" />
```

## See also

- [Variants](variants.md)
- [Blade components](https://github.com/ichava/core/blob/main/docs/tools/blade-components.md)

---

[← Docs index](../README.md#documentation)

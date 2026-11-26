<?php

declare(strict_types=1);

use Simtabi\Laranail\Ichava\IconSetsHealthicons\Enums\Variant;

/**
 * Pure-enum behaviour tests. Anything that touches config.json (default(),
 * isDefault(), getClass(), getPath()) lives in the Feature suite where the
 * Laravel container is bootstrapped.
 */
it(description: 'exposes the outline case value', closure: function () {
    expect(Variant::OUTLINE->getValue())->toBe('outline');
});

it(description: 'exposes the filled case value', closure: function () {
    expect(Variant::FILLED->getValue())->toBe('filled');
});

it(description: 'exposes the outline-24px case value', closure: function () {
    expect(Variant::OUTLINE_24PX->getValue())->toBe('outline-24px');
});

it(description: 'exposes the filled-24px case value', closure: function () {
    expect(Variant::FILLED_24PX->getValue())->toBe('filled-24px');
});

it(description: 'returns every case from values', closure: function () {
    expect(Variant::values())->toBe(['outline', 'filled', 'outline-24px', 'filled-24px']);
});

it(description: 'resolves known values and rejects unknown ones', closure: function () {
    expect(Variant::tryFromValue('outline'))->toBe(Variant::OUTLINE)
        ->and(Variant::tryFromValue('filled'))->toBe(Variant::FILLED)
        ->and(Variant::tryFromValue('outline-24px'))->toBe(Variant::OUTLINE_24PX)
        ->and(Variant::tryFromValue('filled-24px'))->toBe(Variant::FILLED_24PX)
        ->and(Variant::tryFromValue('not-a-real-variant'))->toBeNull();
});

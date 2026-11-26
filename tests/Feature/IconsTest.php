<?php

declare(strict_types=1);

use Simtabi\Laranail\Ichava\Services\IconRegistry;
use Simtabi\Laranail\Ichava\IconSetsHealthicons\Enums\Variant;
use Simtabi\Laranail\Ichava\IconSetsHealthicons\Enums\Category;
use Simtabi\Laranail\Ichava\IconSetsHealthicons\Constants\IconsConstants;
use Simtabi\Laranail\Ichava\IconSetsHealthicons\Providers\IconsServiceProvider;

it(description: 'boots the provider without error', closure: function () {
    $providers = array_keys($this->app->getLoadedProviders());

    expect($providers)->toContain(IconsServiceProvider::class);
});

it(description: 'resolves constants from config json', closure: function () {
    expect(IconsConstants::getVendorPackage())->toBe('ichava/icon-sets-healthicons')
        ->and(IconsConstants::getTitle())->toBe('Health Icons')
        ->and(IconsConstants::getPrefix())->toBe('healthicons')
        ->and(IconsConstants::getDefaultVariant())->toBe('outline');
});

it(description: 'uses the config prefix in enum class helpers', closure: function () {
    expect(Variant::OUTLINE->getClass())->toBe('healthicons-outline')
        ->and(Variant::FILLED->getClass())->toBe('healthicons-filled')
        ->and(Variant::OUTLINE_24PX->getClass())->toBe('healthicons-outline-24px')
        ->and(Variant::FILLED_24PX->getClass())->toBe('healthicons-filled-24px');
});

it(description: 'matches the default variant to config json', closure: function () {
    expect(Variant::default())->toBe(Variant::OUTLINE)
        ->and(Variant::OUTLINE->isDefault())->toBeTrue()
        ->and(Variant::FILLED->isDefault())->toBeFalse()
        ->and(Variant::OUTLINE_24PX->isDefault())->toBeFalse()
        ->and(Variant::FILLED_24PX->isDefault())->toBeFalse();
});

it(description: 'picks up the package in the icon registry', closure: function () {
    $registry = $this->app->make(IconRegistry::class);

    expect($registry->isRegistered('ichava/icon-sets-healthicons'))->toBeTrue(
        'IconRegistry should have ichava/icon-sets-healthicons registered after boot.',
    );
});

it(description: 'ships one directory per variant, holding the measured number of icons', closure: function () {
    // Counted 2026-11-26 from the vendored tree (healthicons 3.1.0). Every upstream
    // style is kept; a refresh that changes a count changes this table in the same
    // pull request, so a silently shrunk or grown variant fails.
    $expected = [
        'outline'      => 776,
        'filled'       => 776,
        'outline-24px' => 288,
        'filled-24px'  => 288,
    ];

    $files = dirname(__DIR__, 2) . '/resources/assets/svg/files';
    $actual = [];

    foreach (glob($files . '/*', GLOB_ONLYDIR) ?: [] as $dir) {
        $actual[basename($dir)] = count(glob($dir . '/*/*.svg') ?: []);
    }

    ksort($expected);
    ksort($actual);

    expect($actual)->toBe($expected)
        ->and(array_keys($actual))->toEqualCanonicalizing(Variant::values());
});

it(description: 'keeps the upstream categories as folders inside each variant, each with a label', closure: function () {
    // Upstream groups its icons in 21 categories; the 24 px redraws have no
    // shapes, specialties or typography. No icon sits outside a category folder.
    $files = dirname(__DIR__, 2) . '/resources/assets/svg/files';
    $labels = require dirname(__DIR__, 2) . '/resources/lang/en/icons.php';
    $expected = ['outline' => 21, 'filled' => 21, 'outline-24px' => 18, 'filled-24px' => 18];
    $inspected = 0;

    foreach ($expected as $variant => $count) {
        $categories = array_map('basename', glob($files . '/' . $variant . '/*', GLOB_ONLYDIR) ?: []);

        expect($categories)->toHaveCount($count)
            ->and(glob($files . '/' . $variant . '/*.svg') ?: [])->toBe([]);

        foreach ($categories as $category) {
            $inspected++;
            expect($labels['categories'])->toHaveKey($category)
                ->and($labels['category_descriptions'])->toHaveKey($category);
        }
    }

    expect($inspected)->toBe(78)
        ->and(array_keys($labels['categories']))->toBe(array_keys($labels['category_descriptions']))
        ->and($labels['categories'])->toHaveCount(21);
});

it(description: 'renders an icon addressed by variant, category and name', closure: function () {
    $registry = app(IconRegistry::class);

    foreach (['outline/blood/blood-bag', 'filled-24px/devices/stethoscope', 'filled/typography/exclamation-point'] as $path) {
        expect($registry->render('ichava/icon-sets-healthicons::' . $path))->toContain('<svg');
    }
});

it(description: 'has a Category case for every category folder on disk', closure: function () {
    $files = dirname(__DIR__, 2) . '/resources/assets/svg/files';
    $onDisk = [];

    foreach (Variant::cases() as $variant) {
        foreach (glob($files . '/' . $variant->value . '/*', GLOB_ONLYDIR) ?: [] as $dir) {
            $onDisk[basename($dir)] = true;
        }
    }

    $onDisk = array_keys($onDisk);
    sort($onDisk);
    $cases = array_column(Category::cases(), 'value');
    sort($cases);

    expect($onDisk)->toHaveCount(21)->toBe($cases);
});

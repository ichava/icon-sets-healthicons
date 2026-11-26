<?php

declare(strict_types=1);

namespace Simtabi\Laranail\Ichava\IconSetsHealthicons\Providers;

use Simtabi\Laranail\Ichava\Providers\IconPackServiceProvider;
use Simtabi\Laranail\Ichava\IconSetsHealthicons\Constants\IconsConstants;
use Simtabi\Laranail\Ichava\IconSetsHealthicons\View\Components\IconComponent;

/**
 * Registers the Health Icons set with the Ichava registry on boot.
 *
 * Core's IconPackServiceProvider names the package from IconsConstants, sets
 * the path from this file, registers <x-icon-sets-healthicons-icon> and the icon
 * directory. This pack depends on ichava/core alone.
 */
class IconsServiceProvider extends IconPackServiceProvider
{
    protected function constantsClass(): string
    {
        return IconsConstants::class;
    }

    protected function componentClass(): string
    {
        return IconComponent::class;
    }
}

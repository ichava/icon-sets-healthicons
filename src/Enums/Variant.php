<?php

declare(strict_types=1);

namespace Simtabi\Laranail\Ichava\IconSetsHealthicons\Enums;

use Simtabi\Laranail\Ichava\Traits\HasIconSetVariants;
use Simtabi\Laranail\Ichava\Contracts\IconSetVariantInterface;
use Simtabi\Laranail\Ichava\IconSetsHealthicons\Constants\IconsConstants;

/**
 * Type-safe variant selection for Health Icons (outline / filled / outline-24px / filled-24px).
 */
enum Variant: string implements IconSetVariantInterface
{
    use HasIconSetVariants;

    case OUTLINE = 'outline';
    case FILLED = 'filled';
    case OUTLINE_24PX = 'outline-24px';
    case FILLED_24PX = 'filled-24px';

    public function getPath(): string
    {
        return IconsConstants::getSvgPath($this->value);
    }

    private static function getDefaultValue(): string
    {
        return IconsConstants::getDefaultVariant() ?? self::OUTLINE->value;
    }

    private static function getClassPrefix(): string
    {
        return IconsConstants::getPrefix();
    }
}

<?php

declare(strict_types=1);

namespace Simtabi\Laranail\Ichava\IconSetsHealthicons\Enums;

/**
 * The 21 categories Health Icons groups its icons in.
 *
 * Inside each ``Variant`` directory under ``resources/assets/svg/files/<variant>/``,
 * icons are filed into a sub-directory named after one of these slugs, so an icon is
 * addressed as ``<variant>/<category>/<name>``. The 24 px variants have no
 * ``shapes``, ``specialties`` or ``typography`` folder, because upstream redrew none
 * of those.
 *
 * A plain backed enum: the engine's variant contract is ``Variant``'s. Its labels are
 * the ``categories`` group of ``resources/lang/en/icons.php``, held to these cases by
 * ``ResourceShapeTest``.
 */
enum Category: string
{
    case BLOOD = 'blood';
    case BODY = 'body';
    case CONDITIONS = 'conditions';
    case CONTRACEPTIVES = 'contraceptives';
    case DEVICES = 'devices';
    case DIAGNOSTICS = 'diagnostics';
    case EMOTIONS = 'emotions';
    case EXERCISE = 'exercise';
    case GRAPHS = 'graphs';
    case MEDICATIONS = 'medications';
    case NUTRITION = 'nutrition';
    case OBJECTS = 'objects';
    case PEOPLE = 'people';
    case PLACES = 'places';
    case PPE = 'ppe';
    case SHAPES = 'shapes';
    case SPECIALTIES = 'specialties';
    case SYMBOLS = 'symbols';
    case TYPOGRAPHY = 'typography';
    case VEHICLES = 'vehicles';
    case ZOONOSES = 'zoonoses';
}

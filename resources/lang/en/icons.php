<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Health Icons -- localisable strings
|--------------------------------------------------------------------------
|
| An overlay, not a second source of truth.
|
| `name` and `description` are deliberately absent. IconRegistry reads those
| from resources/assets/svg/config.json, which is canonical, and a pack that
| also keeps them here ends up with two sources that nothing compares. Every
| pack in the ichava estate that shipped both had already drifted -- one of
| them by describing a different product entirely -- because the translation
| was never loaded and so never checked against anything.
|
| A non-English locale MAY add `name` and `description` to override the
| config.json values. The `en` file must not, and a test enforces that.
|
| Keys under `variants` match Simtabi\Laranail\Ichava\IconSetsHealthicons\Enums\Variant. Add a case there
| and add its label here in the same change; the shipped test compares the two
| and fails if they diverge.
|
| Keys under `categories` are the 21 upstream category folders inside each
| variant directory; IconsTest fails when a folder on disk has no label here.
|
*/

return [
    'variants' => [
        'outline'      => 'Outline',
        'filled'       => 'Filled',
        'outline-24px' => 'Outline 24 px',
        'filled-24px'  => 'Filled 24 px',
    ],

    'variant_descriptions' => [
        'outline'      => 'Outline style, drawn on the 48 px grid',
        'filled'       => 'Filled style, drawn on the 48 px grid',
        'outline-24px' => 'Outline icons redrawn for 24 px, where upstream ships one',
        'filled-24px'  => 'Filled icons redrawn for 24 px, where upstream ships one',
    ],

    'categories' => [
        'blood'          => 'Blood',
        'body'           => 'Body',
        'conditions'     => 'Conditions',
        'contraceptives' => 'Contraceptives',
        'devices'        => 'Devices',
        'diagnostics'    => 'Diagnostics',
        'emotions'       => 'Emotions',
        'exercise'       => 'Exercise',
        'graphs'         => 'Graphs',
        'medications'    => 'Medications',
        'nutrition'      => 'Nutrition',
        'objects'        => 'Objects',
        'people'         => 'People',
        'places'         => 'Places',
        'ppe'            => 'PPE',
        'shapes'         => 'Shapes',
        'specialties'    => 'Specialties',
        'symbols'        => 'Symbols',
        'typography'     => 'Typography',
        'vehicles'       => 'Vehicles',
        'zoonoses'       => 'Zoonoses',
    ],

    'category_descriptions' => [
        'blood'          => "Health Icons' Blood category",
        'body'           => "Health Icons' Body category",
        'conditions'     => "Health Icons' Conditions category",
        'contraceptives' => "Health Icons' Contraceptives category",
        'devices'        => "Health Icons' Devices category",
        'diagnostics'    => "Health Icons' Diagnostics category",
        'emotions'       => "Health Icons' Emotions category",
        'exercise'       => "Health Icons' Exercise category",
        'graphs'         => "Health Icons' Graphs category",
        'medications'    => "Health Icons' Medications category",
        'nutrition'      => "Health Icons' Nutrition category",
        'objects'        => "Health Icons' Objects category",
        'people'         => "Health Icons' People category",
        'places'         => "Health Icons' Places category",
        'ppe'            => "Health Icons' PPE category",
        'shapes'         => "Health Icons' Shapes category",
        'specialties'    => "Health Icons' Specialties category",
        'symbols'        => "Health Icons' Symbols category",
        'typography'     => "Health Icons' Typography category",
        'vehicles'       => "Health Icons' Vehicles category",
        'zoonoses'       => "Health Icons' Zoonoses category",
    ],
];

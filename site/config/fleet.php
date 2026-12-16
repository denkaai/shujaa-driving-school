<?php

// Structured to map cleanly to a future `vehicles` database table.
// Only vehicles with an allowed standalone source image in assets/ are listed.
// mitsubishi-canter and hino-300 are omitted because their only sources are banned gallery collages.
return [
    'grid' => [
        [
            'slug' => 'isuzu-fsr',
            'name' => 'Isuzu FSR',
            'class' => 'Class C',
            'image_slug' => 'trucks/isuzu-fsr',
            'width' => 1536,
            'height' => 1024,
            'large' => true,
        ],
        [
            'slug' => 'toyota-axio',
            'name' => 'Toyota Axio',
            'class' => 'Class B',
            'image_slug' => 'cars/toyota-axio',
            'width' => 1536,
            'height' => 1024,
            'large' => false,
        ],
        [
            'slug' => 'toyota-corolla',
            'name' => 'Toyota Corolla',
            'class' => 'Class B',
            'image_slug' => 'cars/toyota-corolla',
            'width' => 1536,
            'height' => 1024,
            'large' => false,
        ],
        [
            'slug' => 'toyota-fielder',
            'name' => 'Toyota Fielder',
            'class' => 'Class B',
            'image_slug' => 'cars/toyota-fielder',
            'width' => 1536,
            'height' => 1024,
            'large' => false,
        ],
        [
            'slug' => 'toyota-vitz',
            'name' => 'Toyota Vitz',
            'class' => 'Class B',
            'image_slug' => 'cars/toyota-vitz',
            'width' => 1536,
            'height' => 1024,
            'large' => false,
        ],
        [
            'slug' => 'toyota-hiace',
            'name' => 'Toyota Hiace',
            'class' => 'Class D',
            'image_slug' => 'minivans/toyota-hiace',
            'width' => 1536,
            'height' => 1024,
            'large' => false,
        ],
        [
            'slug' => 'toyota-noah',
            'name' => 'Toyota Noah',
            'class' => 'Class B',
            'image_slug' => 'minivans/toyota-noah',
            'width' => 1536,
            'height' => 1024,
            'large' => false,
        ],
    ],
];

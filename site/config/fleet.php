<?php

// Structured to map cleanly to a future `vehicles` database table.
// Only vehicles with an allowed standalone source image in assets/ are listed.
// Mitsubishi Canter and Hino 300 use human-approved crops from hero-fleet-1.png (small grid cells only).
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
            'slug' => 'mazda-demio',
            'name' => 'Mazda Demio',
            'class' => 'Class B',
            'image_slug' => 'cars/mazda-demio',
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
        // Crops from hero-fleet-1.png — approved for small grid cells only, never banners.
        [
            'slug' => 'mitsubishi-canter',
            'name' => 'Mitsubishi Canter',
            'class' => 'Class C',
            'image_slug' => 'fleet/mitsubishi-canter',
            'width' => 768,
            'height' => 512,
            'large' => false,
        ],
        [
            'slug' => 'hino-300',
            'name' => 'Hino 300',
            'class' => 'Class C',
            'image_slug' => 'fleet/hino-300',
            'width' => 768,
            'height' => 512,
            'large' => false,
        ],
    ],
];

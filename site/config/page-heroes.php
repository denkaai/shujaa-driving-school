<?php

// Explicit page banner map for <x-page-hero> (split layout: green panel + photo).
// Photos are the human-approved set from assets/hero-courses-3/4/5 and hero-enrol-1/2/3.
// contact and endorsement reuse hero-enrol-1 because only six banner photos were approved
// and hero-courses-5 was later rejected (Kiambu sign + Fuso Fighter).
return [
    'pages' => [
        'courses' => [
            'image_slug' => 'banners/hero-courses-3',
            'alt' => 'Shujaa Driving School courses banner photo',
        ],
        'enrol' => [
            'image_slug' => 'banners/hero-enrol-1',
            'alt' => 'Shujaa Driving School enrolment banner photo',
        ],
        'fees' => [
            'image_slug' => 'banners/hero-courses-4',
            'alt' => 'Shujaa Driving School fees banner photo',
        ],
        // hero-courses-5 rejected: OCR found "County Government of Kiambu" sign + Mitsubishi Fuso Fighter.
        'endorsement' => [
            'image_slug' => 'banners/hero-enrol-1',
            'alt' => 'Shujaa Driving School endorsement banner photo',
        ],
        'fleet' => [
            'image_slug' => 'banners/hero-enrol-2',
            'alt' => 'Shujaa Driving School fleet banner photo',
        ],
        'faq' => [
            'image_slug' => 'banners/hero-enrol-3',
            'alt' => 'Shujaa Driving School FAQ banner photo',
        ],
        'contact' => [
            'image_slug' => 'banners/hero-enrol-1',
            'alt' => 'Shujaa Driving School contact banner photo',
        ],
    ],
];

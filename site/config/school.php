<?php

return [
    'name' => 'Shujaa Driving School',
    'short_name' => 'Shujaa',
    'badge' => 'NTSA Approved',

    'tagline' => 'Be a hero on the road',
    'taglines' => [
        'Be a hero on the road',
        'Drive Smart. Drive Safe. Be a hero on the road.',
        'We train, you drive, the nation moves.',
    ],

    'phone_display' => '0713 636 664',
    'phone_href' => 'tel:+254713636664',
    'whatsapp_number' => '254713636664',
    'whatsapp_default_message' => 'Hello Shujaa Driving School, I would like to enrol for driving lessons.',

    'hours' => 'Monday to Saturday, 8:00AM to 6:00PM',
    'hours_short' => 'Mon to Sat, 8AM to 6PM',

    'address' => [
        'locality' => 'Thika (Muguga)',
        'po_box' => 'P.O. Box 1520-01000, Thika',
        'class_a_location' => 'Class A lessons take place at Thika (Gatuanyaga), along Thika-Garissa Road.',
        'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Shujaa+Driving+School+Thika',
    ],

    // Hidden until filled by client — render nothing when empty.
    'hidden' => [
        'minimum_age' => [],
        'duration_per_class' => [],
        'instalment_terms' => null,
        'mpesa_paybill' => null,
        'class_videos' => [],
        'google_review_link' => null,
    ],

    'starting_from' => [
        [
            'title' => 'New to driving',
            'subtitle' => 'Class A & Class B',
            'description' => 'Start from scratch on a motorbike or saloon car.',
            'href' => '#courses',
            'image_slug' => 'cars/toyota-axio',
            'width' => 1536,
            'height' => 1024,
            'wide' => true,
        ],
        [
            'title' => 'Adding a class',
            'subtitle' => 'Endorsement (B, C or D)',
            'description' => 'Already licensed? Add another class with NTSA processing.',
            'href' => '#endorsement',
            'image_slug' => 'minivans/toyota-noah',
            'width' => 1536,
            'height' => 1024,
            'wide' => false,
        ],
        [
            'title' => 'Driving for work',
            'subtitle' => 'Class C & Class D',
            'description' => 'Commercial trucks and PSV minibuses with no hidden costs.',
            'href' => '#course-c',
            'image_slug' => 'trucks/isuzu-fsr',
            'width' => 1536,
            'height' => 1024,
            'wide' => false,
        ],
    ],

    // Structured to map cleanly to a future `courses` database table.
    'courses' => [
        [
            'code' => 'A',
            'slug' => 'course-a',
            'name' => 'Class A',
            'vehicle_type' => 'Motorbike',
            'price' => 6000,
            'price_label' => 'KSh 6,000',
            'price_note' => '2 hours per class',
            'location_note' => 'Lessons take place at Thika (Gatuanyaga), along Thika-Garissa Road.',
            'image_slug' => 'hero/motorbike-hero',
            'image_alt' => 'Shujaa Driving School Class A training motorbike',
            'width' => 1536,
            'height' => 1024,
            'includes' => [
                'Motorbike safety and control',
                'Traffic rules and road signs',
                'Defensive riding techniques',
                'Practical riding on road',
                'Confidence and discipline',
            ],
            'vehicles' => [],
            'whatsapp_message' => 'Hello Shujaa Driving School, I would like to enrol for Class A (Motorbike).',
        ],
        [
            'code' => 'B',
            'slug' => 'course-b',
            'name' => 'Class B',
            'vehicle_type' => 'Saloon car',
            'price' => null,
            'price_label' => 'Call for a quote',
            'price_note' => null,
            'location_note' => null,
            'image_slug' => 'cars/toyota-axio',
            'image_alt' => 'Shujaa Driving School Toyota Axio saloon training car',
            'width' => 1536,
            'height' => 1024,
            'includes' => [],
            'vehicles' => [],
            'whatsapp_message' => 'Hello Shujaa Driving School, I would like to enrol for Class B (Saloon car).',
        ],
        [
            'code' => 'C',
            'slug' => 'course-c',
            'name' => 'Class C',
            'vehicle_type' => 'Commercial vehicle',
            'price' => 14000,
            'price_label' => 'KSh 14,000',
            'price_note' => 'Package, no hidden costs',
            'location_note' => null,
            'image_slug' => 'trucks/isuzu-fsr',
            'image_alt' => 'Shujaa Driving School Isuzu FSR commercial training truck',
            'width' => 1536,
            'height' => 1024,
            'includes' => [
                'Professional driving lessons',
                'Road safety and traffic rules',
                'Defensive driving training',
                'Vehicle inspection and maintenance basics',
                'NTSA approved training and certification',
            ],
            'vehicles' => [
                'Isuzu NPR',
                'Isuzu FSR',
                '3 tonne truck',
                '8 tonne truck',
            ],
            'whatsapp_message' => 'Hello Shujaa Driving School, I would like to enrol for Class C (Commercial vehicle).',
        ],
        [
            'code' => 'D',
            'slug' => 'course-d',
            'name' => 'Class D',
            'vehicle_type' => 'Public service vehicle',
            'price' => 10000,
            'price_label' => 'KSh 10,000',
            'price_note' => 'Package, no hidden costs',
            'location_note' => null,
            'image_slug' => 'minivans/toyota-hiace',
            'image_alt' => 'Shujaa Driving School Toyota Hiace PSV training minibus',
            'width' => 1536,
            'height' => 1024,
            'includes' => [
                'Professional driving lessons',
                'Road safety and traffic rules',
                'Defensive driving training',
                'PSV compliance training',
                'Vehicle inspection and maintenance',
                'NTSA approved training',
                'Experienced and certified instructors',
            ],
            'vehicles' => [
                'PSV 14 seater minibus',
                'PSV 16 seater minibus',
                'Large passenger PSV',
            ],
            'whatsapp_message' => 'Hello Shujaa Driving School, I would like to enrol for Class D (Public service vehicle).',
        ],
    ],

    'endorsement' => [
        'title' => 'Endorsement Only',
        'subtitle' => 'Class B, C or D (no practical training) — for existing drivers adding a class to their licence.',
        'price' => 10000,
        'price_label' => 'KSh 10,000 each',
        'ntsa_note' => 'NTSA charges are separate and extra:',
        'ntsa_charges' => [
            ['item' => 'PDL (Provisional Driving Licence)', 'amount' => 650, 'formatted' => 'KSh 650'],
            ['item' => 'Test booking', 'amount' => 1050, 'formatted' => 'KSh 1,050'],
            ['item' => 'Assessment', 'amount' => 2000, 'formatted' => 'KSh 2,000'],
            ['item' => 'Interim driving licence', 'amount' => 750, 'formatted' => 'KSh 750'],
        ],
        'ntsa_total' => [
            'amount' => 4450,
            'formatted' => 'KSh 4,450',
        ],
        'requirements' => [
            'Valid Provisional Driving Licence',
            'National ID / Passport',
            'Passport size photo',
            'Completed application form',
        ],
        'steps' => [
            'Visit our office with the required documents',
            'We process your endorsement application',
            'Pay NTSA fees',
            'Get your endorsement added to your licence',
            'Receive your Interim Driving Licence',
        ],
        'whatsapp_message' => 'Hello Shujaa Driving School, I would like to enrol for an Endorsement (Class B, C or D).',
    ],

    'how_it_works' => [
        [
            'number' => '1',
            'title' => 'Pick a class',
            'detail' => 'Choose Class A, B, C, D or an Endorsement.',
        ],
        [
            'number' => '2',
            'title' => 'WhatsApp us',
            'detail' => 'Send your name, class, and preferred start date.',
        ],
        [
            'number' => '3',
            'title' => 'Bring documents to the office',
            'detail' => 'Visit our Thika (Muguga) office during opening hours.',
        ],
        [
            'number' => '4',
            'title' => 'Train and take mock tests',
            'detail' => 'Complete practical and theory training with mock tests and assessment.',
        ],
    ],

    'why_shujaa_paragraph' => 'Shujaa Driving School is NTSA approved, with experienced certified instructors, practical and theory training, mock tests and assessment, friendly customer care, and quality training you can trust.',

    'faq' => [
        [
            'question' => 'What documents are required for an endorsement?',
            'answer' => 'You need a valid Provisional Driving Licence, National ID or Passport, a passport size photo, and a completed application form.',
        ],
        [
            'question' => 'What are the separate NTSA charges for an endorsement?',
            'answer' => 'NTSA charges are separate and extra: PDL KSh 650, Test booking KSh 1,050, Assessment KSh 2,000, and Interim driving licence KSh 750 — total KSh 4,450.',
        ],
        [
            'question' => 'What are your opening hours?',
            'answer' => 'We are open Monday to Saturday, 8:00AM to 6:00PM.',
        ],
        [
            'question' => 'Where is Shujaa Driving School located?',
            'answer' => 'Our office is in Thika (Muguga), P.O. Box 1520-01000, Thika. Class A motorbike lessons take place at Thika (Gatuanyaga), along Thika-Garissa Road.',
        ],
    ],
];

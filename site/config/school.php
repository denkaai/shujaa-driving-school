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

    'hero_checklist' => [
        'NTSA approved',
        'Practical and theory training',
        'No hidden costs',
        'Mon to Sat, 8AM to 6PM',
    ],

    // Structured to map cleanly to a future `courses` database table.
    'courses' => [
        [
            'code' => 'A',
            'slug' => 'class-a',
            'name' => 'Class A',
            'vehicle_type' => 'Motorbike',
            'price' => 6000,
            'price_label' => 'KSh 6,000',
            'price_note' => '2 hours per class',
            'location_note' => 'Lessons take place at Thika (Gatuanyaga), along Thika-Garissa Road.',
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
            'slug' => 'class-b',
            'name' => 'Class B',
            'vehicle_type' => 'Saloon car',
            'price' => null,
            'price_label' => 'Call for a quote',
            'price_note' => null,
            'location_note' => null,
            'includes' => [],
            'vehicles' => [],
            'whatsapp_message' => 'Hello Shujaa Driving School, I would like to enrol for Class B (Saloon car).',
        ],
        [
            'code' => 'C',
            'slug' => 'class-c',
            'name' => 'Class C',
            'vehicle_type' => 'Commercial vehicle',
            'price' => 14000,
            'price_label' => 'KSh 14,000',
            'price_note' => 'Package, no hidden costs',
            'location_note' => null,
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
            'slug' => 'class-d',
            'name' => 'Class D',
            'vehicle_type' => 'Public service vehicle',
            'price' => 10000,
            'price_label' => 'KSh 10,000',
            'price_note' => 'Package, no hidden costs',
            'location_note' => null,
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
            ['item' => 'PDL (Provisional Driving License)', 'amount' => 650, 'formatted' => 'KSh 650'],
            ['item' => 'Test booking', 'amount' => 1050, 'formatted' => 'KSh 1,050'],
            ['item' => 'Assessment', 'amount' => 2000, 'formatted' => 'KSh 2,000'],
            ['item' => 'Interim driving license', 'amount' => 750, 'formatted' => 'KSh 750'],
        ],
        'ntsa_total' => [
            'amount' => 4450,
            'formatted' => 'KSh 4,450',
        ],
        'requirements' => [
            'Valid Provisional Driving License',
            'National ID / Passport',
            'Passport size photo',
            'Completed application form',
        ],
        'steps' => [
            'Visit our office with the required documents',
            'We process your endorsement application',
            'Pay NTSA fees',
            'Get your endorsement added to your license',
            'Receive your Interim Driving License',
        ],
        'whatsapp_message' => 'Hello Shujaa Driving School, I would like to enrol for an Endorsement (Class B, C or D).',
    ],

    'why_choose' => [
        'NTSA approved',
        'Experienced and certified instructors',
        'Practical and theory training',
        'Mock tests and assessment',
        'Friendly customer care',
        'Quality training you can trust',
    ],

    'enrol_steps' => [
        [
            'number' => '01',
            'title' => 'Reach out on WhatsApp or call',
            'detail' => 'Tell us which licence class (A, B, C, D or Endorsement) you want to take.',
        ],
        [
            'number' => '02',
            'title' => 'Visit our Thika (Muguga) office',
            'detail' => 'Bring your National ID and required documents during opening hours (Mon to Sat, 8AM to 6PM).',
        ],
        [
            'number' => '03',
            'title' => 'Start your training',
            'detail' => 'Begin practical and theory lessons with our certified instructors.',
        ],
    ],
];

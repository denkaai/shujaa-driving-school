<?php

return [
    // Public URL used for canonical links, sitemap.xml, Open Graph and JSON-LD in the
    // static export. Set EXPORT_URL in site/.env — never export with localhost.
    'url' => env('EXPORT_URL'),

    // Draft protection: emits X-Robots-Tag, robots.txt disallow-all and a meta robots
    // noindex tag in site/dist. Set EXPORT_NOINDEX=false at launch.
    'noindex' => env('EXPORT_NOINDEX', true),
];

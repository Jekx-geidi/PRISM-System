<?php

/*
 * Project PRISM settings. Values here are proposals pending stakeholder confirmation
 * (see docs/DECISIONS.md) unless stated otherwise.
 */
return [
    // SECURITY.md: staff MFA before pilot.
    'require_staff_mfa' => (bool) env('PRISM_REQUIRE_STAFF_MFA', true),

    // PRD: display timezone. Storage is always UTC.
    'display_timezone' => 'Asia/Manila',

    // Zones (sitios) of Barangay Paknaan offered at registration, named after farm produce.
    // Supplied by the project owner on 2026-12-09; confirm against the barangay secretary's
    // official list before the pilot. Registration rejects any value not listed here.
    'sitios' => [
        'Zone Mongos',
        'Zone Okra',
        'Zone Sikwa',
        'Zone Kalabasa',
        'Zone Patatas',
        'Zone Gabi',
        'Zone Kamunggay',
        'Zone Paliya',
        'Zone Carrots',
        'Zone Agbate',
        'Zone Repolyo',
        'Zone Pechay',
        'Zone Ube',
        'Zone Luy-a',
        'Zone Camote',
        'Zone Tamatis',
        'Zone Tangkong',
        'Zone Camanse',
        'Zone Sibuyas',
        'Zone Sili',
        'Zone Talong',
        'Zone Batong',
        'Zone Sayote',
        'Zone Ahos',
        'Zone Ganghaan',
    ],

    // Password for synthetic demo accounts created by DatabaseSeeder (never production).
    'seed_password' => env('SEED_PASSWORD', 'password'),
];

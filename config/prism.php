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

    // Behind a hosting proxy (e.g. Vercel) set TRUSTED_PROXIES=* (or a comma list) so HTTPS URLs
    // and client IPs for rate limiting are correct. Unset locally: forwarded headers are ignored.
    'trusted_proxies' => env('TRUSTED_PROXIES'),

    // PRD R15: how many days ahead residents may book (proposal pending barangay confirmation).
    'booking_horizon_days' => (int) env('PRISM_BOOKING_HORIZON_DAYS', 30),
    // Public URL of the logo shown in emails. Must be reachable by mail clients (not behind Vercel login).
    'mail_logo_url' => env('MAIL_LOGO_URL'),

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

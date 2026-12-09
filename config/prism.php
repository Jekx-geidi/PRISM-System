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

    // Sitios of Barangay Paknaan offered at registration. PLACEHOLDERS: replace with the official
    // list from the barangay secretary before any pilot (see PROGRESS.md open decisions).
    'sitios' => [
        'Sitio 1 (placeholder)',
        'Sitio 2 (placeholder)',
        'Sitio 3 (placeholder)',
        'Sitio 4 (placeholder)',
        'Sitio 5 (placeholder)',
    ],

    // Password for synthetic demo accounts created by DatabaseSeeder (never production).
    'seed_password' => env('SEED_PASSWORD', 'password'),
];

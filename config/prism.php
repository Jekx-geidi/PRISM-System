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

    // Password for synthetic demo accounts created by DatabaseSeeder (never production).
    'seed_password' => env('SEED_PASSWORD', 'password'),
];

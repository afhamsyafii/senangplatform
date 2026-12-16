<?php

return [
    'registration' => env('PUBLIC_REGISTRATION', false) === true,
    'terms_version' => env('REGISTRATION_TERMS_VERSION'),
    'registration_ready' => env('REGISTRATION_READY', false) === true,
    'contact_recipient' => env('CONTACT_RECIPIENT'),
    // Exact, independently reviewed URLs only. No provider approvals yet.
    'synthetic_launch' => false,
    'product_links' => [], // keyed by product slug
    'editorial_links' => [],
    'map_links' => [],
    'name' => env('PLATFORM_NAME', 'Senang Platform'),
    'hub_name' => env('HUB_NAME', 'Senang Hub'),
    'identity_name' => env('IDENTITY_NAME', 'Senang ID'),
    'display_timezone' => env('DISPLAY_TIMEZONE', 'Asia/Kuala_Lumpur'),
];

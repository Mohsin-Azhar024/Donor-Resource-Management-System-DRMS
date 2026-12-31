<?php

return [
    // Name shown in the header, on the login page and in emails
    'org_name' => env('ORG_NAME', 'Life For Orphans (LFO)'),

    // Public demo: invented data, one private copy per visitor,
    // no real emails and no file uploads
    'demo' => (bool) env('DEMO_MODE', false),

    // Set to * behind a hosting proxy such as Render, so that links use https
    'trusted_proxies' => env('TRUSTED_PROXIES'),
];

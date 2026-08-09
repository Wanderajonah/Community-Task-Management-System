<?php
return [
    'name' => 'Community Task Management System',
    'short_name' => 'CTMS',
    'url' => getenv('APP_URL') ?: 'http://localhost/groupc/public',
    'env' => getenv('APP_ENV') ?: 'production',
    'timezone' => 'Africa/Kampala',
    'mail_from' => 'no-reply@bandactms.local',
    'maps_provider' => 'leaflet',
    'commission_rate' => 0.05,
    'commission_label' => '5%',
    'google' => [
        'client_id' => getenv('GOOGLE_CLIENT_ID') ?: '',
        'client_secret' => getenv('GOOGLE_CLIENT_SECRET') ?: '',
    ],
];
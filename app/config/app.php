<?php
return [
    'name' => 'Banda CTMS',
    'url' => getenv('APP_URL') ?: 'http://localhost:8000',
    'env' => getenv('APP_ENV') ?: 'production',
    'timezone' => 'Africa/Kampala',
    'mail_from' => getenv('MAIL_FROM') ?: 'no-reply@bandactms.local',
    'maps_provider' => getenv('MAPS_PROVIDER') ?: 'leaflet',
];

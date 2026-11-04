<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Contact & Social Configuration
    |--------------------------------------------------------------------------
    |
    | Contact details for Home Delivery Services Hyderabad.
    | Phone and WhatsApp numbers are read from .env to prevent hardcoding.
    |
    */
    'whatsapp' => env('HDS_WHATSAPP', '923001234567'),
    'phone' => env('HDS_PHONE', '+92 300 1234567'),
    'email' => env('HDS_EMAIL', 'info@hdshyderabad.com'),
    'address' => env('HDS_ADDRESS', 'Hyderabad, Sindh, Pakistan'),
    'facebook' => env('HDS_FACEBOOK', 'https://www.facebook.com/homedeliveryserviceshyderabad'),

    /*
    |--------------------------------------------------------------------------
    | Operating Hours
    |--------------------------------------------------------------------------
    |
    | Standard business hours: 9:00 AM to 10:30 PM daily.
    | Midday break on Fridays is marked as a placeholder until confirmed.
    |
    */
    'hours' => [
        'daily' => '9:00 AM – 10:30 PM',
        // TODO: Client to confirm exact Friday midday prayer break hours
        'friday' => '9:00 AM – 12:30 PM, 2:30 PM – 10:30 PM',
        // TODO: Update note once break hours are finalized with client
        'friday_note' => 'Midday break on Fridays for prayer (confirm exact hours with client)',
    ],

    /*
    |--------------------------------------------------------------------------
    | Initial Admin Account (Seeding)
    |--------------------------------------------------------------------------
    |
    | Read from .env so credentials are never hardcoded. Change before deployment!
    |
    */
    'admin' => [
        'name' => env('ADMIN_NAME', 'HDS Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@hdshyderabad.com'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],
];

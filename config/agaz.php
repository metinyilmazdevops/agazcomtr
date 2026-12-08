<?php

return [
    // Staging: arama motorlarına kapalı ve girişli
    'noindex' => env('AGAZ_NOINDEX', true),
    'gate' => [
        'enabled' => env('STAGING_GATE', true),
        'user' => env('STAGING_USER', 'Admin'),
        // Varsayılan: "Admin" şifresinin bcrypt hash'i. Canlıya geçerken değiştirilecek.
        'password_hash' => env('STAGING_PASSWORD_HASH', '$2y$12$gsBANurJcRpyf.LJDH4zo.mg0jyCwmJEQVkperhqGzZRyzmZ/rgHG'),
    ],
    'whatsapp' => env('AGAZ_WHATSAPP', '905054347744'),
    'call' => env('AGAZ_CALL', '+905054347744'),
    'quote_mail_to' => env('AGAZ_QUOTE_MAIL_TO', 'info@agaz.com.tr'),
    'canonical_host' => env('AGAZ_CANONICAL', 'https://www.agaz.com.tr'),
];

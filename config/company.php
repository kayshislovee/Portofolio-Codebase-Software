<?php

return [
    'name' => env('COMPANY_NAME', 'Company'),
    'tagline' => env('COMPANY_TAGLINE', 'Solusi produk digital untuk bisnis Anda.'),
    'email' => env('COMPANY_EMAIL', 'hello@company.com'),
    // Format internasional tanpa tanda +, contoh: 6281234567890
    'whatsapp' => env('COMPANY_WHATSAPP', '6281234567890'),
    'address' => env('COMPANY_ADDRESS', 'Jakarta, Indonesia'),
    'social' => [
        'instagram' => env('COMPANY_INSTAGRAM', 'https://instagram.com'),
        'linkedin' => env('COMPANY_LINKEDIN', 'https://linkedin.com'),
        'youtube' => env('COMPANY_YOUTUBE', 'https://youtube.com'),
    ],

    // Filter platform (pill)
    'platforms' => ['android' => 'Android', 'ios' => 'iOS', 'web' => 'Web'],

    // Filter kategori (dropdown)
    'categories' => [
        'company-profile' => 'Company Profile',
        'mobile-app' => 'Mobile App',
        'on-demand' => 'On-Demand',
        'corporate-website' => 'Corporate Website',
        'marketplace-service' => 'Marketplace & Service',
        'web-dev' => 'Web Dev',
        'software' => 'Software',
        'game-dev' => 'Game Dev',
    ],
];

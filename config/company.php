<?php

return [
    'name' => env('COMPANY_NAME', 'Codebase Digital Solutions'),
    'tagline' => env('COMPANY_TAGLINE', 'Solusi produk digital untuk bisnis Anda.'),
    'email' => env('COMPANY_EMAIL', 'codebasedigitalsolutions@gmail.com'),
    // Format internasional tanpa tanda +, contoh: 6281234567890
    'whatsapp' => env('COMPANY_WHATSAPP', '6281353300571'),
    'address' => env('COMPANY_ADDRESS', 'Jl. Kemuda No.6, Tonja, Denpasar Utara, Bali 80237'),
    'social' => [
        'instagram' => env('COMPANY_INSTAGRAM', 'https://www.instagram.com/codebasedigital'),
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

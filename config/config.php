<?php

return [
    // 'base_url' => 'https://server.speedylaundry.co.uk/cdn',
    'base_url' => 'http://localhost/speedy-laundry/cdn',
    'upload_path' => __DIR__ . '/../uploads/',

    'auth_token' => 'secure_cdn_token_123456',

    'admin' => [
        'username' => 'speedylaundry',
        'password' => password_hash('OnRUT^14103', PASSWORD_BCRYPT)
    ],

    'max_size' => 200 * 1024 * 1024, // 200MB

    'allowed' => [
        'image' => ['jpg', 'jpeg', 'png', 'webp', 'svg'],
        'video' => ['mp4', 'webm']
    ]
];

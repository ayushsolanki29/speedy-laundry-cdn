<?php

return [
    'base_url' => 'http://localhost/speedy-laundry/cdn',

    'upload_path' => __DIR__ . '/../uploads/',

    'auth_token' => 'secure_cdn_token_123456',

    'admin' => [
        'username' => 'admin',
        'password' => password_hash('admin@123', PASSWORD_BCRYPT)
    ],

    'max_size' => 200 * 1024 * 1024, // 200MB

    'allowed' => [
        'image' => ['jpg', 'jpeg', 'png', 'webp'],
        'video' => ['mp4', 'webm']
    ]
];

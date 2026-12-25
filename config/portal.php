<?php

return [
    'admin' => [
        'name' => env('SEED_ADMIN_NAME', 'Admin Fakultas Kedokteran'),
        'email' => env('SEED_ADMIN_EMAIL'),
        'password' => env('SEED_ADMIN_PASSWORD'),
    ],

    'editor' => [
        'name' => env('SEED_EDITOR_NAME', 'Editor Fakultas Kedokteran'),
        'email' => env('SEED_EDITOR_EMAIL'),
        'password' => env('SEED_EDITOR_PASSWORD'),
    ],
];

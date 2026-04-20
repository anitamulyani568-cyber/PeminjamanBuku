<?php

return [
    'default_admin' => [
        'name' => env('DEFAULT_ADMIN_NAME', 'Admin'),
        'email' => env('DEFAULT_ADMIN_EMAIL', 'admin@gmail.com'),
        'password' => env('DEFAULT_ADMIN_PASSWORD', 'admin12345'),
    ],
    'fine_rate' => 2000, // Rp per hari telat
    'max_borrows_per_user' => 3,
    'max_borrow_days' => 14,
];


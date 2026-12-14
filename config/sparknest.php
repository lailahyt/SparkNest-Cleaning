<?php

return [
    'admin' => [
        'name'     => env('ADMIN_NAME', 'SparkNest Admin'),
        'email'    => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
    // Penerima email notifikasi permintaan baru.
    'owner_email' => env('OWNER_EMAIL'),
];

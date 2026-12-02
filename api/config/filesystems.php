<?php

return [
    'default' => env('FILESYSTEM_DISK', 'local'),
    'disks' => [
        // Compliance documents live on the private disk and are served only via time-limited authorised links.
        'local' => ['driver' => 'local', 'root' => storage_path('app/private'), 'serve' => false, 'throw' => true],
        'public' => ['driver' => 'local', 'root' => storage_path('app/public'), 'url' => env('APP_URL').'/storage', 'visibility' => 'public', 'throw' => true],
    ],
    'links' => [public_path('storage') => storage_path('app/public')],
];

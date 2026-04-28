<?php
// Central configuration for local development.
// Keep credentials out of git if you publish this project.

return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 5432,
        'name' => 'materiel_emballage',
        'user' => 'postgres',
        'pass' => 'postgres',
        'charset' => 'utf8',
    ],
    'app' => [
        'name' => "materiel_emballage",
        // Change to a long random string if you deploy (not needed for local demo).
        'session_name' => 'MESESSID',
        // Base URL path prefix. Use '' when `public/` is the Apache/nginx docroot,
        // or when using `php -S … -t public`. If empty, `/…/public` is inferred from
        // SCRIPT_NAME (e.g. XAMPP: /hdhili4/public/...).
        'base_path' => '',
    ],
];


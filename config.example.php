<?php
/**
 * LCO Management System - Example Configuration
 * Copy this file to config.local.php and update values for your environment.
 */
return [
    'app' => [
        'name' => 'LCO Management System',
        'env' => 'local', // local | production
        'debug' => true,
        // XAMPP example: http://localhost/lco-management/public
        'base_url' => 'http://localhost/lco-management/public',
        'timezone' => 'Asia/Kolkata',
        'key' => 'change-this-to-a-random-32-char-string',
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'lco_management',
        'username' => 'root',
        // XAMPP MySQL default password is usually empty
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name' => 'LCOSESSID',
        'lifetime' => 7200,
    ],
    'uploads' => [
        'max_size_mb' => 5,
        'allowed_extensions' => ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'],
        'allowed_mimes' => [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ],
    ],
];

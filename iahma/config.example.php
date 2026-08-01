<?php
declare(strict_types=1);

/**
 * IAHMA Application Configuration Template
 *
 * Copy this file to config.local.php and fill in your values.
 * Never commit config.local.php to version control.
 */

return [

    // -----------------------------------------------------------------------
    // Database
    // -----------------------------------------------------------------------
    'DB_HOST'    => 'localhost',
    'DB_NAME'    => 'progretiontracker',
    'DB_USER'    => '',
    'DB_PASS'    => '',
    'DB_CHARSET' => 'utf8mb4',

    // -----------------------------------------------------------------------
    // Application
    // -----------------------------------------------------------------------
    'APP_NAME'     => 'IAHMA TECHNOLOGY',

    /**
     * APP_ENV: 'local' | 'production'
     */
    'APP_ENV'   => 'local',

    /**
     * APP_DEBUG: true shows detailed errors; false shows a generic message.
     */
    'APP_DEBUG' => true,

    /**
     * APP_URL: Leave empty to auto-detect from $_SERVER, or set an explicit
     * base URL (e.g. 'http://localhost/iahma' — no trailing slash).
     */
    'APP_URL' => '',

    'APP_TIMEZONE' => 'Asia/Kolkata',

    // -----------------------------------------------------------------------
    // Session
    // -----------------------------------------------------------------------
    'SESSION_NAME' => 'iahma_session',

    // -----------------------------------------------------------------------
    // Uploads
    // -----------------------------------------------------------------------
    'UPLOAD_MAX_BYTES' => 5242880, // 5 MB

    // -----------------------------------------------------------------------
    // Business defaults
    // -----------------------------------------------------------------------
    'DEFAULT_GST_RATE'  => 18,
    'DEFAULT_PAGE_SIZE' => 25,
    'CURRENCY'             => 'INR',
    // Do not name this CURRENCY_SYMBOL — that identifier is reserved by PHP.
    'APP_CURRENCY_SYMBOL'  => "\u{20B9}",
];

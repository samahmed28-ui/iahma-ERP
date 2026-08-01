<?php
declare(strict_types=1);

/**
 * Application bootstrap.
 *
 * Include this file at the top of every entry-point PHP page to initialise
 * the full application stack.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/audit.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/upload.php';

// Start session with secure parameters
auth_boot();

// Security headers — sent before any output
if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

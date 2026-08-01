<?php
declare(strict_types=1);

/**
 * Secure file download endpoint.
 *
 * Usage: download.php?f=upload-image/filename.ext
 *
 * - Auth required.
 * - Only files inside the upload-image directory are served.
 * - Path traversal is prevented by canonicalising and comparing prefixes.
 * - Content-Type is detected via finfo.
 */

include('authentication.php');  // loads bootstrap + auth_require

$requested = trim((string) ($_GET['f'] ?? ''));

if ($requested === '') {
    http_response_code(400);
    exit('Missing file parameter.');
}

// Resolve the upload-image directory (absolute, no trailing slash)
$uploadDir = rtrim(app_base_path('upload-image'), DIRECTORY_SEPARATOR);

// Build and canonicalise the full requested path.
// We strip any leading slash/dot from the parameter first.
$safeRelative = ltrim($requested, '/\\.');
$fullPath     = realpath($uploadDir . DIRECTORY_SEPARATOR . basename($safeRelative));

// If the parameter contains directory separators (path traversal attempt),
// restrict to the basename to be safe.
if (str_contains($requested, '..') || str_contains($requested, "\0")) {
    http_response_code(400);
    audit_log('download_rejected', 'file', $requested, ['reason' => 'path_traversal']);
    exit('Invalid file path.');
}

// Re-resolve with the full relative path (subdirectories under upload-image are allowed)
$fullPathAttempt = realpath($uploadDir . DIRECTORY_SEPARATOR . $safeRelative);

if ($fullPathAttempt === false) {
    http_response_code(404);
    exit('File not found.');
}

// Ensure the resolved path is strictly within the upload directory
if (!str_starts_with($fullPathAttempt, $uploadDir . DIRECTORY_SEPARATOR)
    && $fullPathAttempt !== $uploadDir) {
    http_response_code(403);
    audit_log('download_rejected', 'file', $requested, ['reason' => 'outside_upload_dir']);
    exit('Access denied.');
}

if (!is_file($fullPathAttempt) || !is_readable($fullPathAttempt)) {
    http_response_code(404);
    exit('File not found or not readable.');
}

// Detect MIME type
$finfo    = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $fullPathAttempt);
finfo_close($finfo);

if ($mimeType === false || $mimeType === '') {
    $mimeType = 'application/octet-stream';
}

// Sanitise filename for Content-Disposition
$downloadName = preg_replace('/[^A-Za-z0-9._\-]/', '_', basename($fullPathAttempt));

$fileSize = filesize($fullPathAttempt);

// Audit log
audit_log('download', 'file', $safeRelative);

// Send headers
if (!headers_sent()) {
    header('Content-Type: ' . $mimeType);
    header('Content-Disposition: attachment; filename="' . $downloadName . '"');
    if ($fileSize !== false) {
        header('Content-Length: ' . $fileSize);
    }
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: no-cache');
    header('X-Content-Type-Options: nosniff');
}

// Stream the file
readfile($fullPathAttempt);
exit;

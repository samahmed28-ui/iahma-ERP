<?php
declare(strict_types=1);

/**
 * Secure file upload helper.
 */

if (!function_exists('store_upload')) {
    /**
     * Validate and store a single uploaded file.
     *
     * @param array<string,mixed> $file         Entry from $_FILES
     * @param string[]            $allowedExt   e.g. ['jpg','jpeg','png','pdf']
     * @param string              $subdir        Subdirectory under the project root
     *
     * @return array{ok: bool, path?: string, error?: string, original?: string}
     */
    function store_upload(array $file, array $allowedExt, string $subdir = 'upload-image'): array
    {
        // Never allow executable or server-side script types
        $blockedExt = ['php', 'phtml', 'php3', 'php4', 'php5', 'php7', 'phps',
                        'phar', 'exe', 'sh', 'bat', 'cmd', 'py', 'rb', 'pl',
                        'cgi', 'asp', 'aspx', 'jsp'];

        if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            $errCodes = [
                UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload limit.',
                UPLOAD_ERR_FORM_SIZE  => 'File exceeds form upload limit.',
                UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
                UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder.',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                UPLOAD_ERR_EXTENSION  => 'A PHP extension blocked the upload.',
            ];
            $code  = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
            $error = $errCodes[$code] ?? 'Unknown upload error.';
            return ['ok' => false, 'error' => $error];
        }

        $maxBytes = defined('UPLOAD_MAX_BYTES') ? (int) UPLOAD_MAX_BYTES : 5242880;
        if ($file['size'] > $maxBytes) {
            return ['ok' => false, 'error' => 'File size exceeds the maximum allowed (' . number_format($maxBytes / 1048576, 1) . ' MB).'];
        }

        // Normalise extension
        $originalName = basename((string) ($file['name'] ?? ''));
        $ext          = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (in_array($ext, $blockedExt, true)) {
            return ['ok' => false, 'error' => 'This file type is not permitted.'];
        }

        // Normalise allowed list (lowercase)
        $allowed = array_map('strtolower', $allowedExt);
        if (!in_array($ext, $allowed, true)) {
            return [
                'ok'    => false,
                'error' => 'Only the following file types are allowed: ' . implode(', ', $allowed) . '.',
            ];
        }

        // MIME-type verification via finfo
        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = [
            'jpg'  => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png'  => ['image/png'],
            'gif'  => ['image/gif'],
            'webp' => ['image/webp'],
            'pdf'  => ['application/pdf'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
            'xls'  => ['application/vnd.ms-excel'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'doc'  => ['application/msword'],
            'csv'  => ['text/csv', 'text/plain', 'application/csv'],
        ];

        if (isset($allowedMimes[$ext]) && !in_array($mimeType, $allowedMimes[$ext], true)) {
            return ['ok' => false, 'error' => 'File MIME type does not match its extension.'];
        }

        // Build destination directory
        $destDir = app_base_path($subdir);
        if (!is_dir($destDir)) {
            if (!@mkdir($destDir, 0775, true)) {
                return ['ok' => false, 'error' => 'Could not create upload directory.'];
            }
        }

        // Random filename to avoid collisions and enumeration
        $newName = bin2hex(random_bytes(16)) . '.' . $ext;
        $destPath = $destDir . DIRECTORY_SEPARATOR . $newName;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return ['ok' => false, 'error' => 'Failed to move uploaded file.'];
        }

        // Relative web path (e.g. upload-image/abc123.jpg)
        $webPath = $subdir . '/' . $newName;

        return [
            'ok'       => true,
            'path'     => $webPath,
            'original' => $originalName,
        ];
    }
}

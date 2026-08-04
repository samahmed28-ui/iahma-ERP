<?php
declare(strict_types=1);

namespace App\Services;

use App\Config\Config;
use RuntimeException;

final class FileUpload
{
    public static function store(array $file, string $subdir = 'documents'): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed.');
        }

        $maxMb = (int) (Settings::get('upload_max_size_mb', Config::get('uploads.max_size_mb', 5)));
        $maxBytes = $maxMb * 1024 * 1024;
        if (($file['size'] ?? 0) > $maxBytes) {
            throw new RuntimeException('File exceeds maximum size of ' . $maxMb . ' MB.');
        }

        $original = (string) ($file['name'] ?? 'file');
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed = Config::get('uploads.allowed_extensions', ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx']);
        if (!in_array($ext, $allowed, true)) {
            throw new RuntimeException('File type not allowed. Allowed: ' . implode(', ', $allowed));
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']) ?: '';
        $allowedMimes = Config::get('uploads.allowed_mimes', []);
        if ($allowedMimes && !in_array($mime, $allowedMimes, true)) {
            // Allow common jpeg mime aliases
            if (!($ext === 'jpg' || $ext === 'jpeg') || !in_array($mime, ['image/jpeg', 'image/pjpeg'], true)) {
                if (!in_array($mime, $allowedMimes, true)) {
                    throw new RuntimeException('Invalid file content type.');
                }
            }
        }

        $safeName = bin2hex(random_bytes(16)) . '.' . $ext;
        $dir = PUBLIC_PATH . '/uploads/' . trim($subdir, '/');
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new RuntimeException('Unable to create upload directory.');
        }

        $dest = $dir . '/' . $safeName;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new RuntimeException('Unable to save uploaded file.');
        }
        @chmod($dest, 0644);

        return [
            'file_path' => trim($subdir, '/') . '/' . $safeName,
            'original_filename' => $original,
            'file_type' => $ext,
            'file_size' => (int) $file['size'],
            'mime' => $mime,
        ];
    }
}

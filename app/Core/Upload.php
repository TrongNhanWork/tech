<?php
declare(strict_types=1);

namespace App\Core;

final class Upload
{
    private const ALLOWED_IMAGES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public static function image(array $file, string $directory): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > 3 * 1024 * 1024) {
            throw new \RuntimeException('File upload không hợp lệ hoặc vượt quá 3MB.');
        }

        $mime = mime_content_type($file['tmp_name']);
        if (!isset(self::ALLOWED_IMAGES[$mime])) {
            throw new \RuntimeException('Chỉ hỗ trợ JPG, PNG, WEBP.');
        }

        $relativeDir = trim($directory, '/');
        $targetDir = dirname(__DIR__, 2) . '/public/uploads/' . $relativeDir;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $name = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_IMAGES[$mime];
        $target = $targetDir . '/' . $name;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            throw new \RuntimeException('Không thể lưu file upload.');
        }

        return $relativeDir . '/' . $name;
    }
}

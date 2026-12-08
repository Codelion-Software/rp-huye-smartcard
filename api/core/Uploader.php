<?php
declare(strict_types=1);

/**
 * Single upload handler: validates real MIME via finfo, re-encodes images
 * through GD (strips EXIF), stores under a random name, returns relative path.
 */
final class Uploader
{
    private const IMAGE_MIMES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public static function maxMb(string $kind = 'photo'): int
    {
        $global = (int)(Env::get('UPLOAD_MAX_MB', '2') ?? 2);
        $kindMax = match ($kind) {
            'support-doc' => 5,
            default => $global,
        };
        return $kind === 'support-doc' ? $kindMax : $global;
    }

    /**
     * @param array $file $_FILES entry
     * @param string $dir uploads subfolder (students|support-docs|branding)
     * @param string $kind photo|support-doc|logo
     * @return string relative web path, e.g. uploads/students/ab12cd.jpg
     */
    public static function store(array $file, string $dir, string $kind = 'photo'): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new HttpError('Upload failed.', 400);
        }
        $maxBytes = self::maxMb($kind) * 1024 * 1024;
        if (($file['size'] ?? 0) > $maxBytes) {
            throw new HttpError('File too large (max ' . self::maxMb($kind) . ' MB).', 413);
        }
        $tmp = (string)$file['tmp_name'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file($tmp);

        $allowed = match ($kind) {
            'support-doc' => array_merge(self::IMAGE_MIMES, ['application/pdf' => 'pdf']),
            default => self::IMAGE_MIMES,
        };
        if (!isset($allowed[$mime])) {
            throw new HttpError('Unsupported file type: ' . $mime, 415);
        }
        $ext = $allowed[$mime];
        /* extension must match MIME */
        $origExt = strtolower(pathinfo((string)($file['name'] ?? 'x'), PATHINFO_EXTENSION));
        $extMapOk = match ($ext) {
            'jpg' => in_array($origExt, ['jpg', 'jpeg'], true),
            'png' => $origExt === 'png',
            'webp' => $origExt === 'webp',
            'pdf' => $origExt === 'pdf',
            default => false,
        };
        if (!$extMapOk) {
            throw new HttpError('File extension does not match its content.', 415);
        }

        if ($mime === 'application/pdf') {
            $name = bin2hex(random_bytes(16)) . '.pdf';
            self::ensureDir($dir);
            if (!move_uploaded_file($tmp, self::absPath($dir, $name))) {
                throw new HttpError('Could not store upload.', 500);
            }
            return 'uploads/' . $dir . '/' . $name;
        }

        /* image: verify + GD re-encode */
        $info = @getimagesize($tmp);
        if ($info === false) throw new HttpError('Not a valid image.', 415);
        $img = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($tmp),
            'image/png' => @imagecreatefrompng($tmp),
            'image/webp' => @imagecreatefromwebp($tmp),
            default => false,
        };
        if (!$img) throw new HttpError('Image could not be processed.', 415);

        /* resize to max 600px wide for student photos */
        $maxW = 600;
        $w = imagesx($img); $h = imagesy($img);
        if ($w > $maxW) {
            $nw = $maxW; $nh = (int)round($h * ($maxW / $w));
            $resized = imagecreatetruecolor($nw, $nh);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($img);
            $img = $resized;
        }

        $name = bin2hex(random_bytes(16)) . '.jpg';
        self::ensureDir($dir);
        $dest = self::absPath($dir, $name);
        $ok = imagejpeg($img, $dest, 88);
        imagedestroy($img);
        if (!$ok) throw new HttpError('Image could not be saved.', 500);
        return 'uploads/' . $dir . '/' . $name;
    }

    /** Delete a stored relative path (never delete absolute URLs). */
    public static function remove(?string $relativePath): void
    {
        if (!$relativePath || !str_starts_with($relativePath, 'uploads/')) return;
        $abs = __DIR__ . '/../' . $relativePath;
        if (is_file($abs)) @unlink($abs);
    }

    private static function ensureDir(string $dir): void
    {
        $abs = __DIR__ . '/../uploads/' . $dir;
        if (!is_dir($abs)) @mkdir($abs, 0775, true);
    }

    private static function absPath(string $dir, string $name): string
    {
        return __DIR__ . '/../uploads/' . $dir . '/' . $name;
    }
}

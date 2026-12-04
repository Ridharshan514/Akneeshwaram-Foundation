<?php
/**
 * Akneeshwaram Content Management System
 * Secure Media Upload Handler (Images, PDFs, MP4s)
 * Auto-resizing & WebP compression
 */

if (!defined('AKN_CMS')) {
    require_once __DIR__ . '/config.php';
}
require_once __DIR__ . '/auth.php';

class UploadHandler {
    public static function handleUpload(): void {
        Auth::requireAuth(['admin', 'editor', 'contributor']);
        Auth::verifyCsrf();

        if (empty($_FILES['file'])) {
            http_response_code(400);
            echo json_encode(["error" => "No file uploaded"]);
            exit;
        }

        $file = $_FILES['file'];
        $type = $_POST['type'] ?? 'image'; // image, document, video
        $altText = trim($_POST['alt_text'] ?? '');

        if ($file['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(["error" => "Upload failed with error code: " . $file['error']]);
            exit;
        }

        // Subdirectories
        $baseDir = UPLOAD_DIR;
        $subDirs = ['images', 'documents', 'videos', 'thumbs'];
        foreach ($subDirs as $sd) {
            if (!is_dir($baseDir . $sd)) {
                @mkdir($baseDir . $sd, 0755, true);
            }
        }

        $origName = pathinfo($file['name'], PATHINFO_FILENAME);
        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($origName));
        $uniqueSuffix = substr(bin2hex(random_bytes(6)), 0, 8);

        if ($type === 'image') {
            self::processImage($file, $safeName, $uniqueSuffix, $altText);
        } elseif ($type === 'document') {
            self::processDocument($file, $safeName, $uniqueSuffix);
        } elseif ($type === 'video') {
            self::processVideo($file, $safeName, $uniqueSuffix);
        } else {
            http_response_code(400);
            echo json_encode(["error" => "Invalid upload type"]);
            exit;
        }
    }

    private static function processImage(array $file, string $safeName, string $uniqueSuffix, string $altText): void {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedTypes)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid image format. Allowed: JPG, PNG, WEBP, GIF."]);
            exit;
        }

        // Check if GD library is available
        $hasGd = extension_loaded('gd');
        $destExt = ($hasGd && function_exists('imagewebp')) ? 'webp' : 'jpg';
        $mainFileName = "{$safeName}_{$uniqueSuffix}.{$destExt}";
        $thumbFileName = "{$safeName}_{$uniqueSuffix}_thumb.{$destExt}";

        $mainPath = UPLOAD_DIR . "images/" . $mainFileName;
        $thumbPath = UPLOAD_DIR . "thumbs/" . $thumbFileName;

        if ($hasGd) {
            // Load image based on MIME
            $srcImg = null;
            if ($mime === 'image/jpeg') $srcImg = @imagecreatefromjpeg($file['tmp_name']);
            elseif ($mime === 'image/png') $srcImg = @imagecreatefrompng($file['tmp_name']);
            elseif ($mime === 'image/webp') $srcImg = @imagecreatefromwebp($file['tmp_name']);
            elseif ($mime === 'image/gif') $srcImg = @imagecreatefromgif($file['tmp_name']);

            if ($srcImg) {
                // Auto-orient based on EXIF
                if (function_exists('exif_read_data') && $mime === 'image/jpeg') {
                    $exif = @exif_read_data($file['tmp_name']);
                    if (!empty($exif['Orientation'])) {
                        switch ($exif['Orientation']) {
                            case 3: $srcImg = imagerotate($srcImg, 180, 0); break;
                            case 6: $srcImg = imagerotate($srcImg, -90, 0); break;
                            case 8: $srcImg = imagerotate($srcImg, 90, 0); break;
                        }
                    }
                }

                $origW = imagesx($srcImg);
                $origH = imagesy($srcImg);

                // Resize main image to max 1920 width if larger
                $maxW = 1920;
                if ($origW > $maxW) {
                    $newW = $maxW;
                    $newH = (int)(($origH / $origW) * $newW);
                    $resized = imagecreatetruecolor($newW, $newH);
                    imagealphablending($resized, false);
                    imagesavealpha($resized, true);
                    imagecopyresampled($resized, $srcImg, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
                    $saveImg = $resized;
                } else {
                    $saveImg = $srcImg;
                }

                // Save main
                if ($destExt === 'webp') {
                    imagewebp($saveImg, $mainPath, 82);
                } else {
                    imagejpeg($saveImg, $mainPath, 85);
                }

                // Create 450px thumbnail
                $thumbW = 450;
                $thumbH = (int)(($origH / $origW) * $thumbW);
                $thumbImg = imagecreatetruecolor($thumbW, $thumbH);
                imagealphablending($thumbImg, false);
                imagesavealpha($thumbImg, true);
                imagecopyresampled($thumbImg, $srcImg, 0, 0, 0, 0, $thumbW, $thumbH, $origW, $origH);

                if ($destExt === 'webp') {
                    imagewebp($thumbImg, $thumbPath, 80);
                } else {
                    imagejpeg($thumbImg, $thumbPath, 80);
                }

                imagedestroy($srcImg);
                if (isset($resized) && $resized !== $srcImg) imagedestroy($resized);
                imagedestroy($thumbImg);
            } else {
                move_uploaded_file($file['tmp_name'], $mainPath);
                $thumbFileName = $mainFileName;
            }
        } else {
            // GD not available, save directly
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $mainFileName = "{$safeName}_{$uniqueSuffix}.{$ext}";
            $mainPath = UPLOAD_DIR . "images/" . $mainFileName;
            move_uploaded_file($file['tmp_name'], $mainPath);
            $thumbFileName = $mainFileName;
        }

        echo json_encode([
            "success" => true,
            "url" => "/uploads/images/" . $mainFileName,
            "thumb_url" => "/uploads/thumbs/" . $thumbFileName,
            "alt_text" => $altText ?: $safeName,
            "filename" => $mainFileName
        ]);
        exit;
    }

    private static function processDocument(array $file, string $safeName, string $uniqueSuffix): void {
        // Must be PDF
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if ($mime !== 'application/pdf') {
            http_response_code(400);
            echo json_encode(["error" => "Only PDF documents are allowed."]);
            exit;
        }

        // Verify magic bytes %PDF-
        $handle = fopen($file['tmp_name'], 'r');
        $header = fread($handle, 5);
        fclose($handle);
        if ($header !== '%PDF-') {
            http_response_code(400);
            echo json_encode(["error" => "Invalid PDF document structure."]);
            exit;
        }

        $fileName = "{$safeName}_{$uniqueSuffix}.pdf";
        $destPath = UPLOAD_DIR . "documents/" . $fileName;

        if (move_uploaded_file($file['tmp_name'], $destPath)) {
            $bytes = filesize($destPath);
            $fileSizeStr = self::formatBytes($bytes);

            echo json_encode([
                "success" => true,
                "url" => "/uploads/documents/" . $fileName,
                "filename" => $fileName,
                "file_size" => $fileSizeStr
            ]);
            exit;
        }

        http_response_code(500);
        echo json_encode(["error" => "Failed to save document."]);
        exit;
    }

    private static function processVideo(array $file, string $safeName, string $uniqueSuffix): void {
        // Max 60MB
        $maxBytes = 60 * 1024 * 1024;
        if ($file['size'] > $maxBytes) {
            http_response_code(400);
            echo json_encode(["error" => "Video file exceeds 60MB limit."]);
            exit;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if ($mime !== 'video/mp4') {
            http_response_code(400);
            echo json_encode(["error" => "Only MP4 videos are supported."]);
            exit;
        }

        $fileName = "{$safeName}_{$uniqueSuffix}.mp4";
        $destPath = UPLOAD_DIR . "videos/" . $fileName;

        if (move_uploaded_file($file['tmp_name'], $destPath)) {
            echo json_encode([
                "success" => true,
                "url" => "/uploads/videos/" . $fileName,
                "filename" => $fileName
            ]);
            exit;
        }

        http_response_code(500);
        echo json_encode(["error" => "Failed to save video."]);
        exit;
    }

    private static function formatBytes(int $bytes): string {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }
        return $bytes . ' B';
    }
}

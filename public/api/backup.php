<?php
/**
 * Akneeshwaram Content Management System
 * Backup & Restore Manager
 */

if (!defined('AKN_CMS')) {
    require_once __DIR__ . '/config.php';
}
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/cache.php';

class BackupManager {
    public static function createBackup(): void {
        Auth::requireAuth(['admin']);
        Auth::verifyCsrf();

        $db = Database::getConnection();
        $dateStr = date('Y-m-d_H-i-s');
        $zipFileName = "akneeswaram_backup_{$dateStr}.zip";
        $tempZipPath = sys_get_temp_dir() . '/' . $zipFileName;

        $zip = new ZipArchive();
        if ($zip->open($tempZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            http_response_code(500);
            echo json_encode(["error" => "Could not create backup zip file."]);
            exit;
        }

        // Generate SQL Dump
        $sqlDump = "-- Akneeshwaram CMS Database Backup\n";
        $sqlDump .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";

        $tables = [
            'users', 'settings', 'blog_posts', 'programs', 'impact_stats',
            'team_members', 'gallery_albums', 'gallery_items', 'documents',
            'form_submissions', 'newsletter_subscribers', 'donations', 'activity_logs'
        ];

        foreach ($tables as $table) {
            try {
                $stmt = $db->query("SELECT * FROM {$table}");
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $sqlDump .= "-- Table: {$table}\n";
                $sqlDump .= "DELETE FROM {$table};\n";

                foreach ($rows as $row) {
                    $keys = array_keys($row);
                    $values = array_map(function($v) use ($db) {
                        if ($v === null) return 'NULL';
                        return $db->quote($v);
                    }, array_values($row));

                    $sqlDump .= "INSERT INTO {$table} (" . implode(', ', $keys) . ") VALUES (" . implode(', ', $values) . ");\n";
                }
                $sqlDump .= "\n";
            } catch (Exception $e) {
                // Table might not exist yet, continue
            }
        }

        $zip->addFromString("database.sql", $sqlDump);

        // Add Uploads Directory
        $uploadsDir = UPLOAD_DIR;
        if (is_dir($uploadsDir)) {
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($uploadsDir, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $name => $file) {
                if (!$file->isDir()) {
                    $filePath = $file->getRealPath();
                    $relativePath = 'uploads/' . substr($filePath, strlen($uploadsDir));
                    $zip->addFile($filePath, $relativePath);
                }
            }
        }

        $zip->close();

        // Stream Zip to Browser
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $zipFileName . '"');
        header('Content-Length: ' . filesize($tempZipPath));
        header('Pragma: no-cache');
        readfile($tempZipPath);
        @unlink($tempZipPath);

        Auth::logActivity($_SESSION['user_id'] ?? null, 'backup_download', 'backup', "Downloaded full backup archive");
        exit;
    }

    public static function restoreBackup(): void {
        Auth::requireAuth(['admin']);
        Auth::verifyCsrf();

        if (empty($_FILES['backup_file']) || $_FILES['backup_file']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(["error" => "No valid backup file uploaded"]);
            exit;
        }

        $file = $_FILES['backup_file'];
        $zip = new ZipArchive();
        if ($zip->open($file['tmp_name']) !== true) {
            http_response_code(400);
            echo json_encode(["error" => "Uploaded file is not a valid zip archive"]);
            exit;
        }

        $db = Database::getConnection();

        // 1. Restore database.sql if present
        $sqlContent = $zip->getFromName('database.sql');
        if ($sqlContent !== false) {
            $queries = explode(";\n", $sqlContent);
            foreach ($queries as $query) {
                $query = trim($query);
                if (!empty($query)) {
                    try {
                        $db->exec($query);
                    } catch (Exception $e) {
                        // ignore single row error
                    }
                }
            }
        }

        // 2. Extract uploads/ safely (prevent Zip Slip path traversal & arbitrary script writes)
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'mp4'];
        if (!is_dir(UPLOAD_DIR)) {
            @mkdir(UPLOAD_DIR, 0755, true);
        }
        $uploadRoot = realpath(UPLOAD_DIR);
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $filename = str_replace('\\', '/', $zip->getNameIndex($i));
            if (!str_starts_with($filename, 'uploads/') || str_ends_with($filename, '/')) {
                continue;
            }
            $relative = substr($filename, 8);
            if ($relative === '' || str_contains($relative, '..') || str_contains($relative, "\0") || str_starts_with($relative, '/')) {
                continue;
            }
            $ext = strtolower(pathinfo($relative, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt, true)) {
                continue;
            }
            $targetPath = UPLOAD_DIR . $relative;
            $targetDir = dirname($targetPath);
            if (!is_dir($targetDir)) {
                @mkdir($targetDir, 0755, true);
            }
            $realTargetDir = realpath($targetDir);
            if ($uploadRoot === false || $realTargetDir === false || !str_starts_with($realTargetDir, $uploadRoot)) {
                continue;
            }
            $content = $zip->getFromIndex($i);
            if ($content !== false) {
                file_put_contents($realTargetDir . DIRECTORY_SEPARATOR . basename($relative), $content);
            }
        }

        $zip->close();

        // Rebuild cache
        CacheManager::rebuild();

        Auth::logActivity($_SESSION['user_id'] ?? null, 'backup_restore', 'backup', "Restored site from backup archive");

        echo json_encode(["success" => true, "message" => "Site restored successfully from backup!"]);
        exit;
    }
}

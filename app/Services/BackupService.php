<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class BackupService
{
    private string $backupPath;

    public function __construct()
    {
        $this->backupPath = storage_path('app/backups');
        $this->ensureBackupDirectory();
    }

    /**
     * Create a new backup
     */
    public function createBackup(array $options = []): array
    {
        try {
            $backupName = $options['name'] ?? 'backup_' . date('Y-m-d_H-i-s');
            $backupType = $options['type'] ?? 'full';
            $compress = $options['compress'] ?? true;
            
            $backupInfo = [
                'id' => uniqid(),
                'name' => $backupName,
                'type' => $backupType,
                'status' => 'in_progress',
                'created_at' => now(),
                'file_path' => null,
                'size' => 0,
            ];

            switch ($backupType) {
                case 'database':
                    $result = $this->backupDatabase($backupName, $compress);
                    break;
                case 'files':
                    $result = $this->backupFiles($backupName, $options, $compress);
                    break;
                case 'full':
                    $result = $this->backupFull($backupName, $options, $compress);
                    break;
                default:
                    throw new \InvalidArgumentException('Invalid backup type');
            }

            $backupInfo = array_merge($backupInfo, $result);
            $backupInfo['status'] = 'completed';

            return $backupInfo;
        } catch (\Exception $e) {
            Log::error('Backup creation failed: ' . $e->getMessage());
            return [
                'status' => 'failed',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Backup database only
     */
    private function backupDatabase(string $backupName, bool $compress = true): array
    {
        $filename = $backupName . '_database.sql';
        $filepath = $this->backupPath . DIRECTORY_SEPARATOR . $filename;

        // For SQLite, we can copy the database file
        $dbPath = database_path('database.sqlite');
        
        if (File::exists($dbPath)) {
            $sqlContent = $this->exportSqliteToSql($dbPath);
            File::put($filepath, $sqlContent);
        } else {
            throw new \Exception('Database file not found');
        }

        if ($compress) {
            $compressedPath = $filepath . '.gz';
            $this->compressFile($filepath, $compressedPath);
            File::delete($filepath);
            $filepath = $compressedPath;
            $filename .= '.gz';
        }

        return [
            'file_path' => $filepath,
            'filename' => $filename,
            'size' => File::size($filepath),
        ];
    }

    /**
     * Backup files only
     */
    private function backupFiles(string $backupName, array $options, bool $compress = true): array
    {
        $filename = $backupName . '_files.zip';
        $filepath = $this->backupPath . DIRECTORY_SEPARATOR . $filename;

        $zip = new ZipArchive();
        if ($zip->open($filepath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            throw new \Exception('Cannot create zip file');
        }

        // Add upload files
        if ($options['include_uploads'] ?? true) {
            $this->addDirectoryToZip($zip, storage_path('app/public'), 'uploads');
        }

        // Add configuration files
        if ($options['include_config'] ?? true) {
            $this->addDirectoryToZip($zip, config_path(), 'config');
        }

        // Add log files
        if ($options['include_logs'] ?? false) {
            $this->addDirectoryToZip($zip, storage_path('logs'), 'logs');
        }

        $zip->close();

        return [
            'file_path' => $filepath,
            'filename' => $filename,
            'size' => File::size($filepath),
        ];
    }

    /**
     * Full system backup
     */
    private function backupFull(string $backupName, array $options, bool $compress = true): array
    {
        $filename = $backupName . '_full.zip';
        $filepath = $this->backupPath . DIRECTORY_SEPARATOR . $filename;

        $zip = new ZipArchive();
        if ($zip->open($filepath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            throw new \Exception('Cannot create zip file');
        }

        // Add database
        $dbPath = database_path('database.sqlite');
        if (File::exists($dbPath)) {
            $zip->addFile($dbPath, 'database/database.sqlite');
        }

        // Add files
        $this->addDirectoryToZip($zip, storage_path('app/public'), 'uploads');
        $this->addDirectoryToZip($zip, config_path(), 'config');

        if ($options['include_logs'] ?? false) {
            $this->addDirectoryToZip($zip, storage_path('logs'), 'logs');
        }

        $zip->close();

        return [
            'file_path' => $filepath,
            'filename' => $filename,
            'size' => File::size($filepath),
        ];
    }

    /**
     * Get list of available backups
     */
    public function getBackupsList(): array
    {
        $backups = [];
        
        if (!File::exists($this->backupPath)) {
            return $backups;
        }

        $files = File::files($this->backupPath);
        
        foreach ($files as $file) {
            $filename = $file->getFilename();
            $extension = $file->getExtension();
            
            // Determine backup type from filename
            $type = 'unknown';
            if (strpos($filename, '_database') !== false) {
                $type = 'database';
            } elseif (strpos($filename, '_files') !== false) {
                $type = 'files';
            } elseif (strpos($filename, '_full') !== false) {
                $type = 'full';
            }

            $backups[] = [
                'id' => md5($filename),
                'name' => pathinfo($filename, PATHINFO_FILENAME),
                'filename' => $filename,
                'type' => $type,
                'size' => $this->formatBytes($file->getSize()),
                'raw_size' => $file->getSize(),
                'created_at' => date('Y-m-d H:i:s', $file->getMTime()),
                'status' => 'completed',
            ];
        }

        // Sort by creation date (newest first)
        usort($backups, function ($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        return $backups;
    }

    /**
     * Delete a backup
     */
    public function deleteBackup(string $backupId): bool
    {
        $backups = $this->getBackupsList();
        $backup = collect($backups)->firstWhere('id', $backupId);
        
        if (!$backup) {
            return false;
        }

        $filepath = $this->backupPath . DIRECTORY_SEPARATOR . $backup['filename'];
        
        if (File::exists($filepath)) {
            return File::delete($filepath);
        }

        return false;
    }

    /**
     * Download a backup
     */
    public function downloadBackup(string $backupId): ?string
    {
        $backups = $this->getBackupsList();
        $backup = collect($backups)->firstWhere('id', $backupId);
        
        if (!$backup) {
            return null;
        }

        $filepath = $this->backupPath . DIRECTORY_SEPARATOR . $backup['filename'];
        
        return File::exists($filepath) ? $filepath : null;
    }

    /**
     * Restore from backup
     */
    public function restoreBackup(string $backupId, array $options = []): bool
    {
        try {
            $backups = $this->getBackupsList();
            $backup = collect($backups)->firstWhere('id', $backupId);
            
            if (!$backup) {
                throw new \Exception('Backup not found');
            }

            $filepath = $this->backupPath . DIRECTORY_SEPARATOR . $backup['filename'];
            
            if (!File::exists($filepath)) {
                throw new \Exception('Backup file not found');
            }

            switch ($backup['type']) {
                case 'database':
                    return $this->restoreDatabase($filepath, $options);
                case 'files':
                    return $this->restoreFiles($filepath, $options);
                case 'full':
                    return $this->restoreFull($filepath, $options);
                default:
                    throw new \Exception('Unknown backup type');
            }
        } catch (\Exception $e) {
            Log::error('Backup restore failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Restore database from backup
     */
    private function restoreDatabase(string $filepath, array $options): bool
    {
        if (!($options['restore_database'] ?? true)) {
            return true;
        }

        $extension = pathinfo($filepath, PATHINFO_EXTENSION);
        
        if ($extension === 'gz') {
            // Decompress first
            $decompressedPath = $this->decompressFile($filepath);
            $sqlContent = File::get($decompressedPath);
            File::delete($decompressedPath);
        } else {
            $sqlContent = File::get($filepath);
        }

        // Execute SQL statements
        $statements = explode(';', $sqlContent);
        DB::beginTransaction();
        
        try {
            foreach ($statements as $statement) {
                $statement = trim($statement);
                if (!empty($statement)) {
                    DB::statement($statement);
                }
            }
            
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Restore files from backup
     */
    private function restoreFiles(string $filepath, array $options): bool
    {
        if (!($options['restore_files'] ?? true)) {
            return true;
        }

        $zip = new ZipArchive();
        if ($zip->open($filepath) !== TRUE) {
            throw new \Exception('Cannot open backup file');
        }

        // Extract to temporary directory first
        $tempDir = storage_path('app/temp_restore_' . uniqid());
        $zip->extractTo($tempDir);
        $zip->close();

        // Move files to their proper locations
        if (File::exists($tempDir . '/uploads')) {
            File::copyDirectory($tempDir . '/uploads', storage_path('app/public'));
        }

        if (File::exists($tempDir . '/config') && ($options['restore_config'] ?? false)) {
            File::copyDirectory($tempDir . '/config', config_path());
        }

        // Cleanup
        File::deleteDirectory($tempDir);

        return true;
    }

    /**
     * Restore full backup
     */
    private function restoreFull(string $filepath, array $options): bool
    {
        $zip = new ZipArchive();
        if ($zip->open($filepath) !== TRUE) {
            throw new \Exception('Cannot open backup file');
        }

        $tempDir = storage_path('app/temp_restore_' . uniqid());
        $zip->extractTo($tempDir);
        $zip->close();

        // Restore database
        if (($options['restore_database'] ?? true) && File::exists($tempDir . '/database/database.sqlite')) {
            File::copy($tempDir . '/database/database.sqlite', database_path('database.sqlite'));
        }

        // Restore files
        if ($options['restore_files'] ?? true) {
            if (File::exists($tempDir . '/uploads')) {
                File::copyDirectory($tempDir . '/uploads', storage_path('app/public'));
            }
        }

        // Restore config
        if (($options['restore_config'] ?? false) && File::exists($tempDir . '/config')) {
            File::copyDirectory($tempDir . '/config', config_path());
        }

        // Cleanup
        File::deleteDirectory($tempDir);

        return true;
    }

    /**
     * Add directory to zip archive recursively
     */
    private function addDirectoryToZip(ZipArchive $zip, string $directory, string $zipPath = ''): void
    {
        if (!File::exists($directory)) {
            return;
        }

        $files = File::allFiles($directory);
        
        foreach ($files as $file) {
            $relativePath = $zipPath . '/' . $file->getRelativePathname();
            $zip->addFile($file->getPathname(), $relativePath);
        }
    }

    /**
     * Compress file with gzip
     */
    private function compressFile(string $source, string $destination): bool
    {
        $content = File::get($source);
        $compressed = gzencode($content, 9);
        return File::put($destination, $compressed) !== false;
    }

    /**
     * Decompress gzip file
     */
    private function decompressFile(string $filepath): string
    {
        $content = File::get($filepath);
        $decompressed = gzdecode($content);
        $tempPath = storage_path('app/temp_' . uniqid() . '.sql');
        File::put($tempPath, $decompressed);
        return $tempPath;
    }

    /**
     * Export SQLite database to SQL format
     */
    private function exportSqliteToSql(string $dbPath): string
    {
        $pdo = new \PDO('sqlite:' . $dbPath);
        $sql = '';

        // Get all tables
        $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'");
        
        foreach ($tables as $table) {
            $tableName = $table['name'];
            
            // Skip sqlite internal tables
            if (strpos($tableName, 'sqlite_') === 0) {
                continue;
            }

            // Get table schema
            $schema = $pdo->query("SELECT sql FROM sqlite_master WHERE type='table' AND name='$tableName'")->fetch();
            $sql .= $schema['sql'] . ";\n\n";

            // Get table data
            $rows = $pdo->query("SELECT * FROM `$tableName`");
            
            foreach ($rows as $row) {
                $values = array_map(function ($value) {
                    return $value === null ? 'NULL' : "'" . addslashes($value) . "'";
                }, array_values($row));
                
                $columns = '`' . implode('`, `', array_keys($row)) . '`';
                $sql .= "INSERT INTO `$tableName` ($columns) VALUES (" . implode(', ', $values) . ");\n";
            }
            
            $sql .= "\n";
        }

        return $sql;
    }

    /**
     * Ensure backup directory exists
     */
    private function ensureBackupDirectory(): void
    {
        if (!File::exists($this->backupPath)) {
            File::makeDirectory($this->backupPath, 0755, true);
        }
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
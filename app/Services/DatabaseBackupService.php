<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PDO;

class DatabaseBackupService
{
    public function createBackup(?int $userId, ?string $keterangan = null): Backup
    {
        $disk = (string) config('arsip.storage_disk', 'local');
        $connection = DB::connection();
        $pdo = $connection->getPdo();
        $driver = $connection->getDriverName();
        $dbName = $connection->getDatabaseName();

        $fileName = 'backup_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', (string) $dbName)
            . '_' . now()->format('Ymd_His') . '_' . Str::lower(Str::random(6)) . '.sql';
        $relativePath = 'backups/' . $fileName;

        $tempPath = tempnam(sys_get_temp_dir(), 'arsip_sql_');
        $handle = fopen($tempPath, 'wb');

        try {
            $this->writeHeader($handle, (string) $dbName, $driver);
            $tableCount = $this->dumpTables($handle, $pdo, $driver);
            $this->writeFooter($handle, $driver);
            fclose($handle);
            $handle = null;

            $hash = hash_file('sha256', $tempPath) ?: '';
            $size = filesize($tempPath) ?: 0;

            $stream = fopen($tempPath, 'rb');
            Storage::disk($disk)->put($relativePath, $stream);
            if (is_resource($stream)) {
                fclose($stream);
            }

            return Backup::create([
                'nama_file' => $fileName,
                'file_path' => $relativePath,
                'ukuran_file' => $size,
                'checksum_sha256' => $hash,
                'jumlah_tabel' => $tableCount,
                'keterangan' => $keterangan ?: 'Backup database penuh',
                'created_by' => $userId,
            ]);
        } finally {
            if (is_resource($handle)) {
                fclose($handle);
            }
            if ($tempPath && is_file($tempPath)) {
                @unlink($tempPath);
            }
        }
    }

    public function assertSafeBackupPath(string $path): void
    {
        $normalized = str_replace('\\', '/', $path);
        abort_if(
            str_contains($normalized, '..') || ! str_starts_with($normalized, 'backups/'),
            403,
            'Path backup tidak valid.'
        );
    }

    private function writeHeader($handle, string $dbName, string $driver): void
    {
        fwrite($handle, "-- ============================================================\n");
        fwrite($handle, "-- Sistem Informasi Pengarsipan Surat Masuk & Surat Keluar\n");
        fwrite($handle, "-- Database Backup: {$dbName} ({$driver})\n");
        fwrite($handle, "-- Dibuat pada: " . now()->format('Y-m-d H:i:s T') . "\n");
        fwrite($handle, "-- ============================================================\n\n");

        if ($driver === 'mysql' || $driver === 'mariadb') {
            fwrite($handle, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
            fwrite($handle, "START TRANSACTION;\n");
            fwrite($handle, "SET time_zone = \"+07:00\";\n");
            fwrite($handle, "SET NAMES utf8mb4;\n");
            fwrite($handle, "SET FOREIGN_KEY_CHECKS = 0;\n\n");
        }
    }

    private function writeFooter($handle, string $driver): void
    {
        if ($driver === 'mysql' || $driver === 'mariadb') {
            fwrite($handle, "\nSET FOREIGN_KEY_CHECKS = 1;\n");
            fwrite($handle, "COMMIT;\n");
        }
    }

    private function dumpTables($handle, PDO $pdo, string $driver): int
    {
        $tables = $this->listTables($pdo, $driver);
        $count = 0;

        foreach ($tables as $table) {
            if (! preg_match('/^[A-Za-z0-9_]+$/', $table)) {
                continue;
            }
            $count++;
            $qTable = $this->quoteIdentifier($table, $driver);

            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "-- Struktur tabel {$qTable}\n");
            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "DROP TABLE IF EXISTS {$qTable};\n");

            $createSql = $this->getCreateTableSql($pdo, $table, $driver);
            if ($createSql !== '') {
                fwrite($handle, $createSql . ";\n\n");
            }

            $this->dumpTableData($handle, $pdo, $table, $qTable, $driver);
        }

        return $count;
    }

    private function listTables(PDO $pdo, string $driver): array
    {
        if ($driver === 'sqlite') {
            $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
            return $stmt ? $stmt->fetchAll(PDO::FETCH_COLUMN) : [];
        }

        $stmt = $pdo->query('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');
        $tables = [];
        if ($stmt) {
            while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
                $tables[] = $row[0];
            }
        }
        sort($tables);

        return $tables;
    }

    private function getCreateTableSql(PDO $pdo, string $table, string $driver): string
    {
        if ($driver === 'sqlite') {
            $stmt = $pdo->prepare("SELECT sql FROM sqlite_master WHERE type='table' AND name = ?");
            $stmt->execute([$table]);
            return (string) ($stmt->fetchColumn() ?: '');
        }

        $stmt = $pdo->query('SHOW CREATE TABLE ' . $this->quoteIdentifier($table, $driver));
        $row = $stmt ? $stmt->fetch(PDO::FETCH_NUM) : false;

        return is_array($row) && isset($row[1]) ? (string) $row[1] : '';
    }

    private function dumpTableData($handle, PDO $pdo, string $table, string $qTable, string $driver): void
    {
        $stmt = $pdo->query("SELECT * FROM {$qTable}");
        if (! $stmt) {
            return;
        }

        $columnCount = $stmt->columnCount();
        if ($columnCount === 0) {
            return;
        }

        $columns = [];
        for ($i = 0; $i < $columnCount; $i++) {
            $meta = $stmt->getColumnMeta($i);
            $columns[] = $this->quoteIdentifier((string) ($meta['name'] ?? 'col_' . $i), $driver);
        }
        $columnList = implode(', ', $columns);

        $batch = [];
        $hasRows = false;

        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $hasRows = true;
            $values = [];
            foreach ($row as $value) {
                if ($value === null) {
                    $values[] = 'NULL';
                } elseif (is_int($value) || is_float($value)) {
                    $values[] = (string) $value;
                } else {
                    $values[] = $pdo->quote((string) $value);
                }
            }
            $batch[] = '(' . implode(', ', $values) . ')';

            if (count($batch) >= 100) {
                fwrite($handle, "INSERT INTO {$qTable} ({$columnList}) VALUES\n" . implode(",\n", $batch) . ";\n");
                $batch = [];
            }
        }

        if (! empty($batch)) {
            fwrite($handle, "INSERT INTO {$qTable} ({$columnList}) VALUES\n" . implode(",\n", $batch) . ";\n");
        }

        if ($hasRows) {
            fwrite($handle, "\n");
        }
    }

    private function quoteIdentifier(string $identifier, string $driver): string
    {
        return $driver === 'sqlite' ? '"' . $identifier . '"' : '`' . $identifier . '`';
    }
}

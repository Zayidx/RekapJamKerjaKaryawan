<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use PDO;

class SqlBackup
{
    public function dump(): string
    {
        $connection = DB::connection();
        $pdo = $connection->getPdo();
        $driver = $connection->getDriverName();

        return match ($driver) {
            'sqlite' => $this->sqliteDump($pdo),
            'mysql', 'mariadb' => $this->mysqlDump($pdo),
            default => throw new InvalidArgumentException("Backup SQL belum didukung untuk driver database {$driver}."),
        };
    }

    private function sqliteDump(PDO $pdo): string
    {
        $lines = [
            '-- Rekap Jam Kerja - SQL backup',
            '-- Generated at '.now()->toIso8601String(),
            'PRAGMA foreign_keys=OFF;',
            'BEGIN TRANSACTION;',
            '',
        ];
        $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name")
            ->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $schema = $pdo->query("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".$pdo->quote($table))
                ->fetchColumn();
            if ($schema) {
                $lines[] = $schema.';';
            }
            $this->appendRows($lines, $pdo, $table, '"');
        }

        $lines[] = 'COMMIT;';
        $lines[] = 'PRAGMA foreign_keys=ON;';

        return implode("\n", $lines);
    }

    private function mysqlDump(PDO $pdo): string
    {
        $lines = [
            '-- Rekap Jam Kerja - SQL backup',
            '-- Generated at '.now()->toIso8601String(),
            'SET FOREIGN_KEY_CHECKS=0;',
            'SET UNIQUE_CHECKS=0;',
            'SET SQL_MODE=\'NO_AUTO_VALUE_ON_ZERO\';',
            '',
        ];
        $tables = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")
            ->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $create = $pdo->query('SHOW CREATE TABLE '.$this->quoteIdentifier($table, '`'))
                ->fetch(PDO::FETCH_ASSOC);
            if ($create && isset($create['Create Table'])) {
                $lines[] = $create['Create Table'].';';
            }
            $this->appendRows($lines, $pdo, $table, '`');
        }

        $lines[] = 'SET UNIQUE_CHECKS=1;';
        $lines[] = 'SET FOREIGN_KEY_CHECKS=1;';

        return implode("\n", $lines);
    }

    private function appendRows(array &$lines, PDO $pdo, string $table, string $quote): void
    {
        $rows = $pdo->query('SELECT * FROM '.$this->quoteIdentifier($table, $quote))->fetchAll(PDO::FETCH_ASSOC);
        if ($rows === []) {
            return;
        }

        $columns = array_keys($rows[0]);
        $columnSql = implode(', ', array_map(fn ($column) => $this->quoteIdentifier($column, $quote), $columns));
        foreach ($rows as $row) {
            $values = array_map(fn ($value) => $this->quoteValue($pdo, $value), array_values($row));
            $lines[] = 'INSERT INTO '.$this->quoteIdentifier($table, $quote)." ({$columnSql}) VALUES (".implode(', ', $values).');';
        }
        $lines[] = '';
    }

    private function quoteValue(PDO $pdo, mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        return $pdo->quote((string) $value);
    }

    private function quoteIdentifier(string $identifier, string $quote): string
    {
        return $quote.str_replace($quote, $quote.$quote, $identifier).$quote;
    }
}

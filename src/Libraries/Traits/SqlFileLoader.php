<?php

declare(strict_types=1);

namespace HaakCo\PostgresHelper\Libraries\Traits;

use Illuminate\Support\Facades\DB;

trait SqlFileLoader
{
    private const STATEMENT_SEPARATOR = "\n-- @statement\n";

    /**
     * Load and execute a SQL file, one statement at a time.
     *
     * PostgreSQL prepares only a single command, so files holding several
     * separate them with STATEMENT_SEPARATOR lines.
     *
     * @throws \RuntimeException
     */
    protected static function executeSqlFile(string $filename): void
    {
        foreach (explode(self::STATEMENT_SEPARATOR, self::loadSqlFile($filename)) as $statement) {
            DB::statement($statement);
        }
    }

    /**
     * Load SQL file contents.
     *
     * @throws \RuntimeException
     */
    protected static function loadSqlFile(string $filename): string
    {
        $path = self::getSqlFilePath($filename);
        self::validateFileExists($path, $filename);

        return self::readFileContents($path, $filename);
    }

    /**
     * Get the full path to a SQL file.
     */
    private static function getSqlFilePath(string $filename): string
    {
        return __DIR__ . '/../sql/' . $filename;
    }

    /**
     * Validate that a file exists.
     *
     * @throws \RuntimeException
     */
    private static function validateFileExists(string $path, string $filename): void
    {
        if (!file_exists($path)) {
            throw new \RuntimeException("SQL file not found: {$filename}");
        }
    }

    /**
     * Read file contents safely.
     *
     * @throws \RuntimeException
     */
    private static function readFileContents(string $path, string $filename): string
    {
        $contents = file_get_contents($path);

        if (false === $contents) {
            throw new \RuntimeException("Failed to read SQL file: {$filename}");
        }

        return $contents;
    }
}

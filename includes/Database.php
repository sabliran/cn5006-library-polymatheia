<?php
/**
 * Database connection class (PDO, singleton).
 *
 * @package Polymatheia
 */
final class Database
{
    /** @var PDO|null Shared connection for the current request. */
    private static ?PDO $pdo = null;

    /** Not instantiable — use Database::connection(). */
    private function __construct()
    {
    }

    /**
     * Returns the shared PDO connection, opening it on first use.
     *
     * Uses exceptions for errors, real prepared statements and
     * associative fetches by default.
     *
     * @return PDO
     * @throws PDOException When the server cannot be reached.
     */
    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                DB_HOST,
                DB_PORT,
                DB_NAME
            );
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$pdo;
    }
}

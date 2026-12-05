<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;
use RuntimeException;

/**
 * One shared database connection, plus a few short helpers for running queries.
 * Always pass user input through $params, never glue it into the SQL string.
 */
class Database
{
    private static ?PDO $connection = null;

    public static function connect(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            config('db.host'),
            config('db.port'),
            config('db.name'),
            config('db.charset', 'utf8mb4')
        );

        try {
            self::$connection = new PDO($dsn, config('db.user'), config('db.password'), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $error) {
            throw new RuntimeException(
                'Could not connect to the database. Check app/config.php and make sure MySQL is running.',
                0,
                $error
            );
        }

        return self::$connection;
    }

    /** Runs a query and gives back the statement. */
    public static function run(string $sql, array $params = []): PDOStatement
    {
        $statement = self::connect()->prepare($sql);
        $statement->execute($params);

        return $statement;
    }

    /** Every matching row, as a list of arrays. */
    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::run($sql, $params)->fetchAll();
    }

    /** The first matching row, or null if nothing matched. */
    public static function fetchOne(string $sql, array $params = []): ?array
    {
        $row = self::run($sql, $params)->fetch();

        return $row === false ? null : $row;
    }

    /** A single value, like the result of COUNT(*). */
    public static function fetchValue(string $sql, array $params = []): mixed
    {
        return self::run($sql, $params)->fetchColumn();
    }

    /** The id of the row that was just inserted. */
    public static function lastInsertId(): string
    {
        return self::connect()->lastInsertId();
    }
}

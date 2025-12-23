<?php

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

/**
 * I Implement Singelton Pattern for Database Connection to ensure there is only one database connection object throght application 
 */
class Database
{
    private static ?PDO $pdoInstance = null;
    private const DB_PATH = __DIR__ . '/../../database/sample.db';

    // private constructor prevent create instance of clasee
    private function __construct()
    {
    }

    // private clone function prevent douplicate instance
    public function __clone()
    {
        
    }

    public static function getConnection(): PDO
    {
        if (self::$pdoInstance === null) {
            try {
                self::$pdoInstance = new PDO('sqlite:' . self::DB_PATH);
                self::$pdoInstance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                // Handle connection error
                echo "Database connection error: " . $e->getMessage();
            }
        }
        return self::$pdoInstance;
    }

    public static function closeConnection(): void
    {
        self::$pdoInstance = null;
    }
}
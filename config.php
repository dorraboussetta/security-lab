<?php

class Database
{
    private static ?PDO $pdo = null;

    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {
            // Local development credentials: change these to match your MySQL setup.
            $host = '127.0.0.1';
            $database = 'security_lab';
            $username = 'root';
            $password = '';

            self::$pdo = new PDO(
                "mysql:host=$host;dbname=$database;charset=utf8mb4",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // TODO [Partie 2 / 7.2]: Configure native prepared statements.
                ]
            );
        }

        return self::$pdo;
    }
}

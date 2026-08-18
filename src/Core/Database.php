<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
            $port = $_ENV['DB_PORT'] ?? '3306';
            $db   = $_ENV['DB_DATABASE'] ?? 'securedoc';
            $user = $_ENV['DB_USERNAME'] ?? 'root';
            $pass = $_ENV['DB_PASSWORD'] ?? '';
            $charset = 'utf8mb4';

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                // Try connecting directly to database
                $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                // If database doesn't exist (error code 1049), auto-create it
                if ($e->getCode() == 1049 || str_contains($e->getMessage(), 'Unknown database')) {
                    try {
                        $dsnNoDb = "mysql:host=$host;port=$port;charset=$charset";
                        $pdo = new PDO($dsnNoDb, $user, $pass, $options);
                        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
                        
                        // Connect to newly created db
                        $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
                        self::$instance = new PDO($dsn, $user, $pass, $options);
                        
                        // Auto-run schema migrations
                        self::migrate(self::$instance);
                    } catch (PDOException $createEx) {
                        throw new PDOException("Gagal membuat database otomatis: " . $createEx->getMessage(), (int)$createEx->getCode());
                    }
                } else {
                    throw new PDOException($e->getMessage(), (int)$e->getCode());
                }
            }

            // Ensure tables exist
            self::migrate(self::$instance);
        }

        return self::$instance;
    }

    private static function migrate(PDO $pdo): void
    {
        $sql = "
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS encryption_histories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            original_filename VARCHAR(255) NOT NULL,
            stored_filename VARCHAR(255) NOT NULL,
            file_size BIGINT NOT NULL,
            mime_type VARCHAR(255) NOT NULL,
            algorithm VARCHAR(50) NOT NULL DEFAULT 'AES-128',
            mode VARCHAR(50) NOT NULL DEFAULT 'GCM',
            operation VARCHAR(50) NOT NULL,
            status VARCHAR(50) NOT NULL,
            error_message TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        );
        ";

        try {
            $pdo->exec($sql);
        } catch (PDOException $e) {
            // Ignore table already exists
        }
    }
}

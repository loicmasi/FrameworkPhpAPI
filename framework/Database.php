<?php

class Database {
    private static ?PDO $instance = null; // Déclaration explicite du type

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $host = "db"; // nom du service docker-compose
            $dbname = "test";
            $username = "root";
            $password = "root_password";

            $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

            try {
                self::$instance = new PDO($dsn, $username, $password);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Database connection error: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}

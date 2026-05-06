<?php

class Database {
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            // ── Налаштування ─────────────────────────────────────────
            $host    = '127.0.0.1'; // IP замість 'localhost' — уникає помилки сокета
            $port    = '3306';       // стандартний порт MySQL/MariaDB
            $dbname  = 'cars';
            $user    = 'root';
            $pass    = '';           // у XAMPP пароль зазвичай порожній
            $charset = 'utf8mb4';
            // ─────────────────────────────────────────────────────────

            $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            self::$instance = new PDO($dsn, $user, $pass, $options);
        }

        return self::$instance;
    }
}

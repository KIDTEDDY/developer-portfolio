<?php

class Database
{
    private string $host;
    private string $database;
    private string $username;
    private string $password;

    public function __construct()
    {
        $localConfig = dirname(__DIR__, 2) . '/database.local.php';

        if (file_exists($localConfig)) {
            $config = require $localConfig;

            $this->host = $config['host'];
            $this->database = $config['database'];
            $this->username = $config['username'];
            $this->password = $config['password'];
        } else {
            $this->host = getenv('DB_HOST') ?: 'localhost';
            $this->database = getenv('DB_NAME') ?: 'developer_portfolio';
            $this->username = getenv('DB_USER') ?: 'root';
            $this->password = getenv('DB_PASSWORD') ?: '';
        }
    }

    public function connect(): PDO
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4";

            $pdo = new PDO($dsn . ';port=' . (getenv('DB_PORT') ?: '3306'), $this->username, $this->password, getenv('DB_PORT') ? [PDO::MYSQL_ATTR_SSL_CA => '/etc/ssl/certs/ca-certificates.crt'] : []);

            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            return $pdo;
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());

            throw new RuntimeException("Unable to connect to the database.");
        }
    }
}

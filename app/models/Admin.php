
<?php

require_once __DIR__ . '/../config/database.php';

class Admin
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    // Find administrator by username
    public function findByUsername(string $username): ?array
    {
        $sql = "SELECT * FROM admin_users WHERE username = :username LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':username' => $username
        ]);

        $admin = $stmt->fetch();

        return $admin ?: null;
    }

    // Authenticate administrator
    public function authenticate(
        string $username,
        string $password
    ): ?array {
        $admin = $this->findByUsername($username);

        if (!$admin) {
            return null;
        }

        if (!password_verify($password, $admin['password'])) {
            return null;
        }

        return $admin;
    }
}

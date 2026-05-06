<?php

require_once __DIR__ . '/../Database.php';

class ManagerDAO {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function findAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM managers ORDER BY full_name");
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM managers WHERE employee_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO managers (full_name, position, phone) VALUES (?, ?, ?)"
        );
        return $stmt->execute([
            $data['full_name'],
            $data['position'],
            $data['phone'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE managers SET full_name = ?, position = ?, phone = ? WHERE employee_id = ?"
        );
        return $stmt->execute([
            $data['full_name'],
            $data['position'],
            $data['phone'],
            $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM managers WHERE employee_id = ?");
        return $stmt->execute([$id]);
    }
}

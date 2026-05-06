<?php

require_once __DIR__ . '/../Database.php';

class TestDriveDAO {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function findAll(): array {
        $stmt = $this->pdo->query("
            SELECT td.*,
                   CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
                   m.full_name AS manager_name,
                   car.model AS car_model
            FROM test_drive td
            JOIN customers c ON td.customer_id = c.customer_id
            LEFT JOIN managers m ON td.employee_id = m.employee_id
            JOIN car ON td.vin_number = car.vin_number
            ORDER BY td.date DESC, td.start_time
        ");
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM test_drive WHERE test_drive_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getNextId(): int {
        $stmt = $this->pdo->query("SELECT COALESCE(MAX(test_drive_id), 0) + 1 FROM test_drive");
        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): bool {
        $id = $this->getNextId();
        $stmt = $this->pdo->prepare(
            "INSERT INTO test_drive (test_drive_id, date, start_time, status, customer_id, employee_id, vin_number)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $id,
            $data['date'],
            $data['start_time'],
            $data['status'],
            $data['customer_id'],
            $data['employee_id'] ?: null,
            $data['vin_number'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE test_drive SET date = ?, start_time = ?, status = ?,
             customer_id = ?, employee_id = ?, vin_number = ? WHERE test_drive_id = ?"
        );
        return $stmt->execute([
            $data['date'],
            $data['start_time'],
            $data['status'],
            $data['customer_id'],
            $data['employee_id'] ?: null,
            $data['vin_number'],
            $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM test_drive WHERE test_drive_id = ?");
        return $stmt->execute([$id]);
    }
}

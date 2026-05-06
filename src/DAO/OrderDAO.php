<?php

require_once __DIR__ . '/../Database.php';

class OrderDAO {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function findAll(): array {
        $stmt = $this->pdo->query("
            SELECT o.*, 
                   CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
                   m.full_name AS manager_name,
                   car.model AS car_model
            FROM orders o
            JOIN customers c ON o.customer_id = c.customer_id
            LEFT JOIN managers m ON o.employee_id = m.employee_id
            JOIN car ON o.vin_number = car.vin_number
            ORDER BY o.order_date DESC
        ");
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE order_no = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getNextOrderNo(): int {
        $stmt = $this->pdo->query("SELECT COALESCE(MAX(order_no), 100) + 1 FROM orders");
        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): bool {
        $orderNo = $this->getNextOrderNo();
        $stmt = $this->pdo->prepare(
            "INSERT INTO orders (order_no, order_date, total_amount, payment_status, customer_id, employee_id, vin_number)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $orderNo,
            $data['order_date'],
            $data['total_amount'],
            $data['payment_status'],
            $data['customer_id'],
            $data['employee_id'] ?: null,
            $data['vin_number'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE orders SET order_date = ?, total_amount = ?, payment_status = ?,
             customer_id = ?, employee_id = ?, vin_number = ? WHERE order_no = ?"
        );
        return $stmt->execute([
            $data['order_date'],
            $data['total_amount'],
            $data['payment_status'],
            $data['customer_id'],
            $data['employee_id'] ?: null,
            $data['vin_number'],
            $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM orders WHERE order_no = ?");
        return $stmt->execute([$id]);
    }
}

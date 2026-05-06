<?php

require_once __DIR__ . '/../Database.php';

class CarDAO {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function findAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM car ORDER BY year DESC");
        return $stmt->fetchAll();
    }

    public function findByVin(string $vin): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM car WHERE vin_number = ?");
        $stmt->execute([$vin]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO car (vin_number, year, model, price, color) VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['vin_number'],
            $data['year'],
            $data['model'],
            $data['price'],
            $data['color'],
        ]);
    }

    public function update(string $vin, array $data): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE car SET year = ?, model = ?, price = ?, color = ? WHERE vin_number = ?"
        );
        return $stmt->execute([
            $data['year'],
            $data['model'],
            $data['price'],
            $data['color'],
            $vin,
        ]);
    }

    public function delete(string $vin): bool {
        $stmt = $this->pdo->prepare("DELETE FROM car WHERE vin_number = ?");
        return $stmt->execute([$vin]);
    }
}

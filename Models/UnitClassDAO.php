<?php

namespace Models;

use PDO;

class UnitClassDAO extends BasePDODAO {
    
    public function getAll(): array {
        $sql = "SELECT * FROM UNITCLASS";
        $result = $this->execRequest($sql);
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getByID(int $id): ?array {
        $sql = "SELECT * FROM UNITCLASS WHERE id = ?";
        $result = $this->execRequest($sql, [$id]);
        $data = $result->fetch(PDO::FETCH_ASSOC);
        return $data ? $data : null;
    }
    
    public function create(array $data): bool {
        $sql = "INSERT INTO UNITCLASS (name, url_img) VALUES (?, ?)";
        try {
            $result = $this->execRequest($sql, [$data['name'], $data['urlImg']]);
            return $result->rowCount() > 0;
        } catch (\Exception $e) {
            return false;
        }
    }
}
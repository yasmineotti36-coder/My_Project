<?php

namespace Models;

use PDO;

class OriginDAO extends BasePDODAO {
    
    public function getAll(): array {
        $sql = "SELECT * FROM ORIGIN";
        $result = $this->execRequest($sql);
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getByID(int $id): ?array {
        $sql = "SELECT * FROM ORIGIN WHERE id = ?";
        $result = $this->execRequest($sql, [$id]);
        $data = $result->fetch(PDO::FETCH_ASSOC);
        return $data ? $data : null;
    }
    
    public function create(string $name, string $urlImg): bool {
        $sql = "INSERT INTO ORIGIN (name, url_img) VALUES (?, ?)";
        try {
            $result = $this->execRequest($sql, [$name, $urlImg]);
            return $result->rowCount() > 0;
        } catch (\Exception $e) {
            return false;
        }
    }
}
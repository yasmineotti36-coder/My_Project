<?php

namespace Models;

use PDO;

class ElementDAO extends BasePDODAO {
    
    public function getAll(): array {
        $sql = "SELECT * FROM ELEMENT";
        $result = $this->execRequest($sql);
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getByID(int $id): ?array {
        $sql = "SELECT * FROM ELEMENT WHERE id = ?";
        $result = $this->execRequest($sql, [$id]);
        $data = $result->fetch(PDO::FETCH_ASSOC);
        return $data ? $data : null;
    }
    
    public function create(string $name, string $urlImg): bool {
        $sql = "INSERT INTO ELEMENT (name, url_img) VALUES (?, ?)";
        try {
            $result = $this->execRequest($sql, [$name, $urlImg]);
            return $result->rowCount() > 0;
        } catch (\Exception $e) {
            return false;
        }
    }
}
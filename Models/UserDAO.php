<?php

namespace Models;

use PDO;

class UserDAO extends BasePDODAO {
    
    public function getByUsername(string $username): ?array {
        $sql = "SELECT * FROM users WHERE username = ?";
        $result = $this->execRequest($sql, [$username]);
        $data = $result->fetch(PDO::FETCH_ASSOC);
        return $data ? $data : null;
    }
    
    public function getById(string $id): ?array {
        $sql = "SELECT * FROM users WHERE id = ?";
        $result = $this->execRequest($sql, [$id]);
        $data = $result->fetch(PDO::FETCH_ASSOC);
        return $data ? $data : null;
    }
}
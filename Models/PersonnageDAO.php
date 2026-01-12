<?php

namespace Models;

use PDO;

class PersonnageDAO extends BasePDODAO
{
    // Retourne un array de données brutes
    public function getAll(): array
    {
        $sql = "SELECT * FROM personnage ORDER BY name";
        $result = $this->execRequest($sql);
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }

    // Retourne UN array de données brutes ou null
    public function getByID(string $id): ?array
    {
        $sql = "SELECT * FROM personnage WHERE id = ?";
        $result = $this->execRequest($sql, [$id]);
        $data = $result->fetch(PDO::FETCH_ASSOC);
        return $data ? $data : null;
    }

    public function createPersonnage(array $data): bool
    {
        $sql = "INSERT INTO personnage (id, name, element, unitclass, origin, rarity, url_img) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $result = $this->execRequest($sql, [
            $data['id'],
            $data['name'],
            $data['element'],
            $data['unitclass'],
            $data['origin'] ?? null,
            $data['rarity'],
            $data['url_img'] ?? ''
        ]);
        
        return $result !== false;
    }

    public function updatePersonnage(array $data): bool
    {
        $sql = "UPDATE personnage 
                SET name = ?, element = ?, unitclass = ?, origin = ?, rarity = ?, url_img = ?
                WHERE id = ?";
        
        $result = $this->execRequest($sql, [
            $data['name'],
            $data['element'],
            $data['unitclass'],
            $data['origin'] ?? null,
            $data['rarity'],
            $data['url_img'] ?? '',
            $data['id']
        ]);
        
        return $result !== false;
    }

    public function deletePersonnage(string $id): bool
    {
        $sql = "DELETE FROM personnage WHERE id = ?";
        $result = $this->execRequest($sql, [$id]);
        
        return $result !== false;
    }
}
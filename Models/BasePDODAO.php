<?php

namespace Models;

use Config\Config;
use PDO;
use PDOException;

abstract class BasePDODAO {
    private $db;

    // Fonction pour obtenir la connexion PDO
    private function getDB() {
        if ($this->db == null) {
            try {
                // Récupération des paramètres de connexion depuis Config
                $dsn = Config::get('dsn');
                $user = Config::get('user');
                $pass = Config::get('pass');

                // Création de l'instance PDO
                $this->db = new PDO($dsn, $user, $pass);
                $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
            }
        }
        return $this->db;
    }

    // Fonction pour exécuter une requête SQL
    protected function execRequest($sql, $params = null) {
        try {
            $db = $this->getDB();
            
            if ($params == null) {
                // Requête sans paramètres
                $result = $db->query($sql);
            } else {
                // Requête préparée avec paramètres
                $result = $db->prepare($sql);
                $result->execute($params);
            }
            
            return $result;
        } catch (PDOException $e) {
            die("Erreur lors de l'exécution de la requête : " . $e->getMessage());
        }
    }
}
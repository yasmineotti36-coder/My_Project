<?php

namespace Controllers\Router\Route;

use Controllers\Router\Route;
use Controllers\PersoController;

class RouteAddPerso extends Route {
    private PersoController $controller;
    
    public function __construct(PersoController $controller) {
        $this->controller = $controller;
    }
    
    public function get($params = []): void {
    // Afficher le formulaire vide
    $this->controller->displayAddPerso();
}
    
    public function post($params = []): void {
    try {
        // Récupérer les données du formulaire
        $data = [
            "name" => parent::getParam($params, "name", false),
            "element" => intval(parent::getParam($params, "element_id", false)),
            "origin" => intval(parent::getParam($params, "origin_id", false)),
            "unitclass" => intval(parent::getParam($params, "unitclass_id", false)),
            "rarity" => 5, // Par défaut 5 étoiles
        ];
        
        // Gérer l'upload de l'image
        $imageUrl = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $uploadDir = 'public/img/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $fileName = uniqid() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                $imageUrl = $uploadPath;
            }
        }
        
        $data['url_img'] = $imageUrl;
        
        // Appeler le contrôleur pour créer le personnage
        $this->controller->addPerso($data);
        
    } catch (\Exception $e) {
        $this->controller->displayAddPerso("❌ Erreur : " . $e->getMessage());
    }
    }
}
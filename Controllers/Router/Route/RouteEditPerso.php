<?php
namespace Controllers\Router\Route;

use Controllers\PersoController;
use Controllers\Router\Route;

class RouteEditPerso extends Route {
    private PersoController $controller;
    
    public function __construct(PersoController $controller) {
        $this->controller = $controller;
    }
    
    public function get($params = []): void {
        try {
            $id = parent::getParam($params, "id", false);
            $this->controller->displayEditPerso($id);
        } catch (\Exception $e) {
            $this->controller->displayAddPerso("❌ ID manquant.");
        }
    }
    
    public function post($params = []): void {
        try {
            $data = [
                "id" => parent::getParam($params, "id", false),
                "name" => parent::getParam($params, "name", false),
                "element" => intval(parent::getParam($params, "element_id", false)),
                "origin" => intval(parent::getParam($params, "origin_id", false)),
                "unitclass" => intval(parent::getParam($params, "unitclass_id", false)),
                "rarity" => 5,
            ];
            
            // Gérer l'image si uploadée
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $uploadDir = 'public/img/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $fileName = uniqid() . '.' . $fileExtension;
                $uploadPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $data['url_img'] = $uploadPath;
                }
            }
            
            $this->controller->editPersoAndIndex($data);
            
        } catch (\Exception $e) {
            $this->controller->displayAddPerso("❌ Erreur : " . $e->getMessage());
        }
    }
}
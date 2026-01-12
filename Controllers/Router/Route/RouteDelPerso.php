<?php
namespace Controllers\Router\Route;

use Controllers\PersoController;
use Controllers\Router\Route;

class RouteDelPerso extends Route {
    private PersoController $controller;
    
    public function __construct(PersoController $controller) {
        $this->controller = $controller;
    }
    
    public function get($params = []): void {
        try {
            // CORRIGÉ : cherche "idPerso" au lieu de "id"
            $id = parent::getParam($params, "idPerso", false);
            $this->controller->deletePersoAndIndex($id);
        } catch (\Exception $e) {
            $this->controller->deletePersoAndIndex("");
        }
    }
    
    public function post($params = []): void {
        // Pas utilisé pour la suppression
    }
}
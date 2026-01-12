<?php
namespace Controllers\Router\Route;

use Controllers\MainController;
use Controllers\Router\Route;

class RouteLogs extends Route {
    private MainController $controller;
    
    public function __construct(MainController $controller) {
        $this->controller = $controller;
    }
    
    public function get($params = []): void {
        $this->controller->displayLogs($params['file'] ?? null);
    }
    
    public function post($params = []): void {
        // Pas utilisé
    }
}
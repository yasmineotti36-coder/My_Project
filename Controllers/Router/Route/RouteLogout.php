<?php

namespace Controllers\Router\Route;

use Controllers\Router\Route;
use Controllers\MainController;

class RouteLogout extends Route {
    private MainController $controller;
    
    public function __construct(MainController $controller) {
        $this->controller = $controller;
    }
    
    public function get(array $params = []) {
        $this->controller->logout();
    }
    
    public function post(array $params = []) {
        $this->controller->logout();
    }
}
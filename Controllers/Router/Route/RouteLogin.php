<?php

namespace Controllers\Router\Route;

use Controllers\Router\Route;
use Controllers\MainController;

class RouteLogin extends Route {
    private MainController $controller;
    
    public function __construct(MainController $controller) {
        $this->controller = $controller;
    }
    
    public function get(array $params = []) {
        $this->controller->displayLogin();
    }
    
    public function post(array $params = []) {
        try {
            $username = parent::getParam($params, "username", false);
            $password = parent::getParam($params, "password", false);
            
            $this->controller->processLogin($username, $password);
            
        } catch (\Exception $e) {
            $message = new \Helpers\Message(
                $e->getMessage(),
                \Helpers\Message::MESSAGE_COLOR_ERROR,
                "Erreur"
            );
            $this->controller->displayLogin($message);
        }
    }
}
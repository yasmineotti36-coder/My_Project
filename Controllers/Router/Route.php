<?php

namespace Controllers\Router;

use Exception;

abstract class Route implements IRouteSecurity {
    
    abstract public function get(array $params = []);
    abstract public function post(array $params = []);
    
    public function action(array $params = [], string $method = 'GET') {
        if ($method === 'POST') {
            $this->post($params);
        } else {
            $this->get($params);
        }
    }
    
    protected function getParam(array $array, string $paramName, bool $canBeEmpty = true) {
        if (isset($array[$paramName])) {
            if (!$canBeEmpty && empty($array[$paramName])) {
                throw new Exception("Paramètre '$paramName' vide");
            }
            return $array[$paramName];
        } else {
            throw new Exception("Paramètre '$paramName' absent");
        }
    }
    
    // Implémentation par défaut de IRouteSecurity
    public function isRouteProtected(): bool {
        return false;
    }
    
    public function protectRoute(): void {
        // Ne fait rien pour les routes non protégées
    }
}
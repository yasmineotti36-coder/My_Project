<?php

namespace Controllers\Router;

use Service\AuthService;
use Exception;

abstract class ProtectedRoute extends Route implements IRouteSecurity {
    
    private ?string $loggedUserId = null;
    protected AuthService $authService;
    
    public function __construct() {
        $this->authService = new AuthService();
    }
    
    public function isRouteProtected(): bool {
        return true;
    }
    
    public function protectRoute(): void {
        if (!$this->authService::isLoggedIn()) {
            throw new Exception("Vous devez être connecté pour accéder à cette page.");
        }
        
        $this->loggedUserId = $_SESSION['userUID'] ?? null;
    }
    
    protected function getLoggedUserId(): ?string {
        return $this->loggedUserId;
    }
}
<?php

namespace Controllers\Router;

interface IRouteSecurity {
    public function isRouteProtected(): bool;
    public function protectRoute(): void;
}
<?php

namespace Exceptions;

use Exception;

class RouteNotFoundException extends Exception
{
    public function __construct(string $message = "Route non trouvée", int $code = 404, Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
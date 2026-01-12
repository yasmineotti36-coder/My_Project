<?php

namespace Controllers\Router\Route;

use Controllers\Router\Route;
use Controllers\PersoController;

class RouteAddElement extends Route
{
    private PersoController $controller;

    public function __construct(PersoController $controller)
    {
        $this->controller = $controller;
    }

    public function get(array $params = []): void
    {
        $this->controller->displayAddElement();
    }

    public function post(array $params = []): void
    {
        try {
            $type = parent::getParam($params, "type", false);
            $name = parent::getParam($params, "name", false);
            $urlImg = parent::getParam($params, "url_img", true);

            $data = [
                "type" => $type,
                "name" => $name,
                "url_img" => $urlImg ?? ''
            ];

            $this->controller->addElement($data);

        } catch (\Exception $e) {
            $this->controller->displayAddElement(
                new \Helpers\Message($e->getMessage(), \Helpers\Message::MESSAGE_COLOR_ERROR, "Erreur")
            );
        }
    }
}
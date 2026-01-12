<?php

namespace Controllers\Router;

use Controllers\MainController;
use Controllers\PersoController;
use Exceptions\RouteNotFoundException;

class Router
{
    private array $routeList = [];
    private array $ctrlList = [];
    private string $action_key;

    public function __construct(string $name_of_action_key = "action")
    {
        $this->action_key = $name_of_action_key;
        $this->createControllerList();
        $this->createRouteList();
    }

    private function createControllerList(): void
    {
        $this->ctrlList = [
            "main" => new MainController(),
            "perso" => new PersoController()
        ];
    }

   private function createRouteList(): void
{
    $this->routeList = [
        "index" => new Route\RouteIndex($this->ctrlList["main"]),
        "add-perso" => new Route\RouteAddPerso($this->ctrlList["perso"]),
        "edit-perso" => new Route\RouteEditPerso($this->ctrlList["perso"]),
        "del-perso" => new Route\RouteDelPerso($this->ctrlList["perso"]),
        "add-perso-element" => new Route\RouteAddElement($this->ctrlList["perso"]),
        "logs" => new Route\RouteLogs($this->ctrlList["main"]),
        "login" => new Route\RouteLogin($this->ctrlList["main"]),
        "logout" => new Route\RouteLogout($this->ctrlList["main"])  // ⭐ UTILISE RouteLogout
    ];
}

    public function routing(array $get, array $post): void
{
    try {
        $method = !empty($post) ? 'POST' : 'GET';

        if (isset($get[$this->action_key])) {
            $action = $get[$this->action_key];

            if (isset($this->routeList[$action])) {
                $route = $this->routeList[$action];
                
                // Vérifier si la route est protégée
                if ($route->isRouteProtected()) {
                    try {
                        $route->protectRoute();
                    } catch (\Exception $e) {
                        $message = new \Helpers\Message(
                            $e->getMessage(),
                            \Helpers\Message::MESSAGE_COLOR_ERROR,
                            "Accès refusé"
                        );
                        $this->ctrlList["main"]->displayLogin($message);
                        return;
                    }
                }
                
                if ($method === 'POST') {
                    $route->action($post, 'POST');
                } else {
                    $route->action($get, 'GET');
                }
            } else {
                throw new RouteNotFoundException("Route '$action' non trouvée");
            }
        } else {
            $this->routeList["index"]->action([], 'GET');
        }

    } catch (RouteNotFoundException $e) {
        echo "<h1>Erreur 404</h1>";
        echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<a href='index.php'>Retour à l'accueil</a>";
    } catch (\Exception $e) {
        echo "<h1>Erreur</h1>";
        echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<a href='index.php'>Retour à l'accueil</a>";
    }
}
}
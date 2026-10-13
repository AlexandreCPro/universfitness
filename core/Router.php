<?php

class Router
{
    private array $routes = [];
    private string $route = '';

    public function __construct() {}

    public function run(string $url): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'POST' && array_key_exists('_method', $_POST)) {
            $method = strtoupper($_POST['_method']);
        }

        define('ENTITY', explode('/', trim($url, '/'))[0]);

        // protection CSRF : tout formulaire POST doit renvoyer le jeton de la session
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrfValide()) {
            flash('error', 'Session expirée ou formulaire invalide, recommence.');
            redirect('/adherent');
        }

        // l'action de la route = une méthode de Controller (controller.php)
        $this->route = (array_key_exists($url, $this->routes[$method] ?? []))
            ? $this->routes[$method][$url]->getAction()
            : 'notFound';

        $action = $this->route;
        Controller::$action();
    }

    public function getRoute(): string
    {
        return $this->route;
    }

    public function get(Route $route): void
    {
        $this->routes['GET'][$route->getUrl()] = $route;
    }

    public function post(Route $route): void
    {
        $this->routes['POST'][$route->getUrl()] = $route;
    }

    public function patch(Route $route): void
    {
        $this->routes['PATCH'][$route->getUrl()] = $route;
    }

    public function put(Route $route): void
    {
        $this->routes['PUT'][$route->getUrl()] = $route;
    }

    public function delete(Route $route): void
    {
        $this->routes['DELETE'][$route->getUrl()] = $route;
    }
}

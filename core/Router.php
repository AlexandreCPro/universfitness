<?php

class Router
{
    private array $routes = [];
<<<<<<< HEAD

    public function get(string $url, callable $action): void
    {
        $this->routes['GET'][$url] = $action;
    }

    public function post(string $url, callable $action): void
    {
        $this->routes['POST'][$url] = $action;
    }

    public function patch(string $url, callable $action): void
    {
        $this->routes['PATCH'][$url] = $action;
    }

    public function delete(string $url, callable $action): void
    {
        $this->routes['DELETE'][$url] = $action;
    }
=======
    private string $route = '';

    public function __construct() {}
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2

    public function run(string $url): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

<<<<<<< HEAD
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        if ($method === 'POST' && !csrfValide()) {
            flash('error', 'Session expirée ou formulaire invalide, recommence.');
            redirect('/admin');
        }

        if (isset($this->routes[$method][$url])) {
            ($this->routes[$method][$url])();
        } else {
            http_response_code(404);
            view('error/404');
        }
=======
        if ($method === 'POST' && array_key_exists('_method', $_POST)) {
            $method = strtoupper($_POST['_method']);
        }

        define('ENTITY', explode('/', trim($url, '/'))[0]);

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
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
    }
}

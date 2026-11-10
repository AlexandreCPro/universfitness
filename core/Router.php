<?php

class Router
{
    private array $routes = [];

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

    public function run(string $url): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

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
    }
}

<?php

/**
 * Routeur très simple : associe (méthode HTTP, URL) à une action à exécuter.
 * Une action est un callable, en pratique une closure qui appelle une méthode
 * statique d'un controller : fn() => AdherentController::read().
 */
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

    public function put(string $url, callable $action): void
    {
        $this->routes['PUT'][$url] = $action;
    }

    public function delete(string $url, callable $action): void
    {
        $this->routes['DELETE'][$url] = $action;
    }

    public function run(string $url): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

        // Les formulaires HTML ne savent faire que GET/POST : on simule PATCH/PUT/DELETE
        // via un champ caché <input type="hidden" name="_method" value="PATCH">.
        if ($method === 'POST' && array_key_exists('_method', $_POST)) {
            $method = strtoupper($_POST['_method']);
        }

        // Protection CSRF : tout formulaire POST doit renvoyer le jeton de la session.
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrfValide()) {
            flash('error', 'Session expirée ou formulaire invalide, recommence.');
            redirect('/connexion');
        }

        if (isset($this->routes[$method][$url])) {
            ($this->routes[$method][$url])();
        } else {
            http_response_code(404);
            view('error/404');
        }
    }
}

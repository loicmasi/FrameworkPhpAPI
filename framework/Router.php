<?php

require "../framework/Response.php";

class Router {
    private $routes = [];

    // Enregistrer une route générique
    public function add(string $method, string $path, $callback) {
        $this->routes[] = [
            "method" => strtoupper($method),
            "path" => $path,
            "callback" => $callback
        ];
    }

    // Alias pratiques
    public function get(string $path, callable $callback) {
        $this->add("GET", $path, $callback);
    }

    public function post(string $path, callable $callback) {
        $this->add("POST", $path, $callback);
    }

    public function patch(string $path, callable $callback) {
        $this->add("PATCH", $path, $callback);
    }

    public function delete(string $path, callable $callback) {
        $this->add("DELETE", $path, $callback);
    }

    // Dispatcher la requête
    public function dispatch(string $uri, string $method) {
        foreach ($this->routes as $route) {
            $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([0-9]+)', $route["path"]);

            if (preg_match("#^$pattern$#", $uri, $matches) && $route["method"] === strtoupper($method)) {
                array_shift($matches); // remove full match
                $result = call_user_func_array($route["callback"], $matches);

                // envoyer la réponse JSON si quelque chose est retourné
                if ($result !== null) {
                    Response::json($result);
                }
                return;
            }
        }

        Response::json(["error" => "Route not found"], 404);
    }

}

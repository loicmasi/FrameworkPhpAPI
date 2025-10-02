<?php
require "../framework/Router.php";
require "../framework/Request.php";
require "../app/controllers/UserController.php";

$router = new Router();
$request = new Request();

// CRUD Users
$router->get("/users", function() {
    $controller = new UserController();
    return $controller->index();
});
$router->get("/users/{id}", function($id) {
    $controller = new UserController();
    return $controller->show($id);
});
$router->post("/users", function() use ($request) {
    $controller = new UserController();
    return $controller->create($request->body);
});
$router->patch("/users/{id}", function($id) use ($request) {
    $controller = new UserController();
    return $controller->update($id, $request->body);
});

$router->delete("/users/{id}", function($id) {
    $controller = new UserController();
    return $controller->delete($id);
});


$uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$method = $_SERVER["REQUEST_METHOD"];

$router->dispatch($uri, $method);
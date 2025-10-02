<?php
// framework/Request.php

class Request {
    public $method;
    public $uri;
    public $body;

    public function __construct() {
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $input = file_get_contents('php://input');
        $this->body = json_decode($input, true) ?: [];
    }
}

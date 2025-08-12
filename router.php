<?php
require_once 'functions.php';

$routes = [
    '/' => '/controllers/index.php',
    '/create' => '/controllers/create.php'
];

$uri = $_SERVER['REQUEST_URI'];

 function routeToController($uri, $routes) {
    if (array_key_exists($uri, $routes)) {
        require $routes[$uri];
    } else {
        http_response_code(404);
        require 'views/404.php';
        exit;
    }
}

routeToController($uri, $routes);
?>
<?php
 $routes = [
     '/' => './controllers/index.php',
     '/create' => './controllers/create.php',
     '/contact' => './views/contact.view.php' // todo: moet naar controller verwijzen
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
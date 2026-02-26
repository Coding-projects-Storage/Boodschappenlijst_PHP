<?php

    $http_request_method = $_SERVER["REQUEST_METHOD"];

    if($http_request_method === "GET") {
        include("views/create.view.php");
    } else {
        include './Database.php';
        $config = include './config.php';

        $db = new Database($config);
        
        $db->query("INSERT INTO groceries(name, price, amount) VALUES(:name, :price, :amount)", [
            'name' => $_POST['name'],
            'amount' => $_POST['amount'],
            'price' => $_POST['price']
        ]);

        header("Location: /");
        exit();
    }
?>
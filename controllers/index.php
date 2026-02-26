<?php
  // include hier je nieuwe Database class
  include './Database.php';
  $config = include './config.php';

  // en query alle boodschappen en ken die toe aan $groceries zodat onderstaand associatief array weg kan

  // Create a new instance of the Database class
  $database = new Database($config);

  // Query all groceries from the database
  $groceries = $database->query("SELECT * FROM groceries")->get();

  $totalPrice = 0;

  function calculatePrice($carry, $item) {
      $carry += $item["price"] * $item["amount"];
      return $carry;
  };

  $totalPrice = array_reduce($groceries, "calculatePrice", 0);

  include './views/index.view.php';
?>
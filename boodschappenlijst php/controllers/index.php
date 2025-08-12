<?php
 
  $groceries = [
    ["name" => "Bread", "price" => 1.00, "amount" => 3, "carry" => 3.00,],
    ["name" => "Broccoli", "price" => 0.99, "amount" => 6, "carry" => 5.94],
    ["name" => "Krentenbollen", "price" => 1.20, "amount" => 1, "carry" => 1.20],
    ["name" => "Apples", "price" => 1.59, "amount" => 4]
  ];
  
  $totalPrice = 0;

  function calculatePrice($carry, $item) {
      $carry += $item["price"] * $item["amount"];
      return $carry;
  };

 $totalPrice = print_r(array_reduce($groceries, "calculatePrice", 0));

 include './../views/index.view.php';
 include './../functions.php';
?>
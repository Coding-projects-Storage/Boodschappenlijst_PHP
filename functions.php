<?php 

 function dd($data) {
   echo "<pre>";
   var_dump($data);
   echo "</pre>";
   exit();
 }

 function urlIs($url) {
    $currentUrl = $_SERVER["REQUEST_URI"];
    return $url === $currentUrl;
 };
?>
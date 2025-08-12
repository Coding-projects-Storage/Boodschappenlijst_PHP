<?php 
 function urlIs($url) {
    $currentUrl = $_SERVER["REQUEST_URI"];
    return $url === $currentUrl;
 }
?>
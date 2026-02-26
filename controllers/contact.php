<?php 
    // TODO: controleer of het om een GET of POST request gaat. Als het om een GET request gaat, laad je de contact view. Als het om een POST gaat, redirect
    // je naar de overzichtspagina op / (geburuik hier de header functie voor)

    //Heb ook al zo'n vergelijkbare functie in create.php, dus kan die niet met include?

    if ($_SERVER['REQUEST_METHOD'] === 'GET'){
        include 'views/contact_view.php';
    }else {
        header('Location: /');
        exit();
    };
?>
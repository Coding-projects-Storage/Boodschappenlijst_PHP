<?php 
    include 'functions.php';

    // insert header
    include 'views/partials/header.php';

    // include navigation menu
    include "views/partials/nav.php";

    // start route, load page body
    include 'router.php';

    // insert footer
    include 'views/partials/footer.php';
?>
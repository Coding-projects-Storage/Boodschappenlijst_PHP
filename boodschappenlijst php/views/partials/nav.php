<nav>
    <ul>
        <li <?php echo urlIs("/controllers/create.php") ? "class='active'" : ''; ?>><a href="create.php">Your shopping cart.</a></li>
        <li <?php echo urlIs("/controllers/index.php") ? "class='active'" : ''; ?>><a href="index.php">Click here to see your selected products.</a></li>
    </ul>
</nav>
<nav>
    <ul>
        <li <?php echo urlIs("/") ? "class='active'" : ''; ?>><a href="/">Your shopping cart</a></li>
        <li <?php echo urlIs("/create") ? "class='active'" : ''; ?>><a href="/create">Add new product</a></li>
        <li <?php echo urlIs("/contact") ? "class='active'" : ''; ?>><a href="/contact">Stay in contact with us!</a></li>
    </ul>
</nav>
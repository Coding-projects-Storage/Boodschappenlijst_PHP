<main>
    <form action="create.php" method="POST">

        <label for ="name">Product Name:</label>
        <input type="text" id ="name" name ="name" required value = "<?php echo $_POST["name"]; ?>">

        <label for ="quantity">Quantity:</label>
        <input type ="number" id ="quantity" name ="quantity" step = "1" required value = "<?php echo $_POST["amount "]; ?>">

        <label for ="unit_price">Unit Price:</label>
        <input type ="number" id="unit_price" name="unit_price" step="0.01" required value = "<?php echo $_POST["price"]; ?>">

        <button type ="submit">Add to shopping cart.</button>
    </form>
</main>
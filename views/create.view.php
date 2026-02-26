<main>
    <form action="create" method="POST">

        <label for ="name">Product Name:</label>
        <input type="text" id ="name" name ="name" required value = "<?php echo $_POST["name"] ?? ""; ?>">

        <label for ="amount">Amount:</label>
        <input type ="number" id ="amount" name ="amount" step = "1" required value = "<?php echo $_POST["amount "] ?? ""; ?>">

        <label for ="price">Unit Price:</label>
        <input type ="number" id="price" name="price" step="0.01" required value = "<?php echo $_POST["price"] ?? ""; ?>">

        <button type ="submit">Add to shopping cart.</button>
    </form>
</main>
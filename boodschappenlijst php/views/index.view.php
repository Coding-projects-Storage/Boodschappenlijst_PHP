<!DOCTYPE html>
<html lang="en">

<body>
    
<table class="table table-striped table-hover">
  
     <header>
        <h1>Shopping cart overview.</h1>
    </header>
    
    <body>
        <?php include "./../functions.php"; ?>
        <?php include "./../views/partials/nav.php"; ?>
      <tr class="table-dark">
        <th>Product</th>
        <th>Price</th>
        <th>Amount</th>
        <th>Subtotal</th>
      </tr>

      <?php foreach($groceries as $grocery) { ?>

      <tr>
        <td><?php echo $grocery['name']; ?></td>
        <td><?php echo $grocery['price']; ?></td>
        <td><?php echo $grocery['amount']; ?></td>
        <td><?php echo $grocery['price'] * $grocery['amount']; ?></td>
      </tr>

      <?php }?>

      <tr class="table-success">
        <td colspan="3">Total</td>
        <td><?php echo $totalPrice;?></td>
      </tr>
    </body>

  </table>

</body>

</html>
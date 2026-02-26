
<table class="table table-striped table-hover">
  
     <header>
        <h1>Shopping cart overview.</h1>
    </header>
    
      <tr class="table-dark">
        <th>Product</th>
        <th>Price</th>
        <th>Amount</th>
        <th>Subtotal</th>
      </tr>

      <?php foreach($groceries as $grocery) { ?>

      <tr>
        <td><?php echo $grocery['name']; ?></td>
        <td><?php echo round($grocery['price'], 2); ?></td>
        <td><?php echo $grocery['amount']; ?></td>
        <td><?php echo $grocery['price'] * $grocery['amount']; ?></td>
      </tr>

      <?php }?>

      <tr class="table-success">
        <td colspan="3">Total</td>
        <td><?php echo $totalPrice;?></td>
      </tr>
  </table>
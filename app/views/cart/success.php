<!-- ==== ORDER SUCCESS ==== -->
<main id="cart-page">
  <div class="container text-center" id="order-success">
    <h1>Thank You!</h1>
    <p class="large">We have processed your order and you can visit us and see your table.</p>

    <p>
      Order number: <strong>#<?php echo (int) $order['id']; ?></strong> |
      Table: <strong><?php echo (int) $order['table']; ?></strong> |
      Total: <strong>$<?php echo (int) $order['total']; ?></strong>
    </p>

    <a href="index.php" class="btn btn-continue">Back to Home</a>
  </div>
</main>

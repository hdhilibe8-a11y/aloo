<?php
$title = 'Checkout - Matériel d’Emballage';
require_once __DIR__ . '/partials/header.php';

if (!is_logged_in()) {
  $_SESSION['flash_error'] = 'Please login to checkout.';
  header('Location: ' . url_to('login.php?next=checkout.php'));
  exit;
}
?>

<div class="hero hero--compact">
  <h1>Checkout</h1>
  <p>
    This demo will send your cart items to the server and create an order.
  </p>
</div>

<div style="margin-top:16px;">
  <div class="section-title">Review cart</div>
  <div data-cart-mount></div>
</div>

<form method="post" action="<?= htmlspecialchars(public_post_url('api/order_create.php'), ENT_QUOTES, 'UTF-8') ?>" style="margin-top:16px;">
  <?= csrf_input() ?>
  <input type="hidden" name="cart_json" data-cart-json value="[]">
  <div class="actions">
    <a class="btn" href="<?= htmlspecialchars(url_to('cart.php'), ENT_QUOTES, 'UTF-8') ?>">Back to cart</a>
    <button class="btn btn--primary" type="submit">Place order</button>
  </div>
</form>

<?php require_once __DIR__ . '/partials/footer.php'; ?>


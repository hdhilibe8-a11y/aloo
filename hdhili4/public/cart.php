<?php
$title = 'Cart - Matériel d’Emballage';
require_once __DIR__ . '/partials/header.php';
?>

<div class="toolbar">
  <div>
    <div class="section-title" style="margin:0;">Shopping cart</div>
    <div class="muted" style="margin-top:4px;">Stored locally in your browser (JavaScript).</div>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a class="btn btn--small" href="<?= htmlspecialchars(url_to('products.php'), ENT_QUOTES, 'UTF-8') ?>">Continue shopping</a>
    <button class="btn btn--small btn--danger" type="button" onclick="window.ME_CART?.clearCart?.(); location.reload();">Clear cart</button>
  </div>
</div>

<div data-cart-mount></div>

<div style="margin-top:16px;" class="toolbar">
  <div class="muted">Checkout requires login and will create an order in PostgreSQL.</div>
  <a class="btn btn--primary" href="<?= htmlspecialchars(url_to('checkout.php'), ENT_QUOTES, 'UTF-8') ?>">Proceed to checkout</a>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>


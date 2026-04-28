<?php
require_once __DIR__ . '/../backend/repositories/products_repo.php';
require_once __DIR__ . '/../backend/product_images.php';

$id = (int)($_GET['id'] ?? 0);
$p = $id > 0 ? products_find($id) : null;

$title = $p ? ($p['name'] . ' - Product') : 'Product';
require_once __DIR__ . '/partials/header.php';
?>

<?php if (!$p): ?>
  <div class="flash flash--error">Product not found.</div>
  <a class="btn" href="<?= htmlspecialchars(url_to('products.php'), ENT_QUOTES, 'UTF-8') ?>">Back to products</a>
<?php else: ?>
  <div class="hero hero--compact">
    <div class="card__img" style="height:220px; margin-bottom:14px;">
      <?php $img = trim((string)($p['image_url'] ?? '')); ?>
      <?php if ($img !== ''): ?>
        <img
          src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>"
          alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>"
          onerror="this.closest('.card__img').innerHTML = '<div class=&quot;card__img--ph&quot;>ME <span>image not found</span></div>';"
        />
      <?php else: ?>
        <img
          src="<?= htmlspecialchars(product_image_data_uri($p), ENT_QUOTES, 'UTF-8') ?>"
          alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>"
        />
      <?php endif; ?>
    </div>
    <h1 style="margin-bottom:6px; font-size:24px;"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p style="margin-top:0;"><?= htmlspecialchars($p['description'], ENT_QUOTES, 'UTF-8') ?></p>
    <div class="toolbar" style="margin: 10px 0 0;">
      <div>
        <div class="price" style="font-size:20px;"><?= htmlspecialchars(number_format((float)$p['price'], 2), ENT_QUOTES, 'UTF-8') ?> €</div>
        <div class="muted" style="margin-top:6px;">Stock: <?= (int)$p['stock'] ?></div>
      </div>
      <div style="display:flex; gap:10px; flex-wrap:wrap; justify-content:flex-end;">
        <a class="btn" href="<?= htmlspecialchars(url_to('products.php'), ENT_QUOTES, 'UTF-8') ?>">Back</a>
        <a class="btn btn--primary"
           href="#"
           data-add-to-cart
           data-id="<?= (int)$p['id'] ?>"
           data-name="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>"
           data-price="<?= htmlspecialchars((string)$p['price'], ENT_QUOTES, 'UTF-8') ?>"
        >Add to cart</a>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/footer.php'; ?>


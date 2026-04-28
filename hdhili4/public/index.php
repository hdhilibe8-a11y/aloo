<?php
$title = 'Home - Matériel d’Emballage';
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/../backend/repositories/products_repo.php';
require_once __DIR__ . '/../backend/product_images.php';

$featured = array_slice(products_list(), 0, 6);
?>

<section class="hero">
  <h1>Packaging materials, simple and fast.</h1>
  <p>
    Découvrez des boîtes, rubans, films étirables et cartons adaptés à votre expédition.
    Cette plateforme est un exemple local (XAMPP + PHP + PostgreSQL) avec panier JavaScript et dashboard admin.
  </p>
  <div class="hero__actions">
    <a class="btn btn--primary" href="<?= htmlspecialchars(url_to('products.php'), ENT_QUOTES, 'UTF-8') ?>">Browse products</a>
    <a class="btn" href="<?= htmlspecialchars(url_to('about.php'), ENT_QUOTES, 'UTF-8') ?>">About us</a>
  </div>
</section>

<h2 class="section-title">Featured products</h2>
<div class="grid">
  <?php foreach ($featured as $p): ?>
    <article class="card">
      <div class="card__img">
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
      <h3><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></h3>
      <p><?= htmlspecialchars(mb_strimwidth($p['description'], 0, 120, '…'), ENT_QUOTES, 'UTF-8') ?></p>
      <div class="card__meta">
        <div class="price"><?= htmlspecialchars(number_format((float)$p['price'], 2), ENT_QUOTES, 'UTF-8') ?> €</div>
        <div style="display:flex; gap:8px; flex-wrap:wrap; justify-content:flex-end;">
          <a class="btn btn--small" href="<?= htmlspecialchars(url_to('product.php?id=' . (int)$p['id']), ENT_QUOTES, 'UTF-8') ?>">Details</a>
          <a class="btn btn--small btn--primary"
             href="#"
             data-add-to-cart
             data-id="<?= (int)$p['id'] ?>"
             data-name="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>"
             data-price="<?= htmlspecialchars((string)$p['price'], ENT_QUOTES, 'UTF-8') ?>"
          >Add</a>
        </div>
      </div>
      <div class="muted" style="margin-top:10px; font-size:13px;">Stock: <?= (int)$p['stock'] ?></div>
    </article>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>


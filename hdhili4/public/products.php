<?php
$title = 'Products - Matériel d’Emballage';
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/../backend/repositories/products_repo.php';
require_once __DIR__ . '/../backend/product_images.php';

$q = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));

$products = products_list($category ?: null);
if ($q !== '') {
  $products = array_values(array_filter($products, function ($p) use ($q) {
    $hay = mb_strtolower(($p['name'] ?? '') . ' ' . ($p['description'] ?? ''));
    return str_contains($hay, mb_strtolower($q));
  }));
}
?>

<div class="toolbar">
  <div>
    <div class="section-title" style="margin:0;">Products</div>
    <div class="muted" style="margin-top:4px;">Filter by category keywords (demo).</div>
  </div>
  <form method="get" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
    <input class="input" style="max-width:260px" name="q" value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>" placeholder="Search products..." />
    <select name="category" style="max-width:220px">
      <?php
        $opts = [
          '' => 'All categories',
          'boîte' => 'Boîtes',
          'ruban' => 'Rubans',
          'film' => 'Films',
          'carton' => 'Cartons',
        ];
        foreach ($opts as $val => $label):
          $sel = ($category === $val) ? 'selected' : '';
      ?>
        <option value="<?= htmlspecialchars($val, ENT_QUOTES, 'UTF-8') ?>" <?= $sel ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn--small btn--primary" type="submit">Apply</button>
    <a class="btn btn--small" href="<?= htmlspecialchars(url_to('products.php'), ENT_QUOTES, 'UTF-8') ?>">Reset</a>
  </form>
</div>

<div class="grid">
  <?php if (!$products): ?>
    <div class="flash" style="grid-column: span 12;">No products found.</div>
  <?php endif; ?>

  <?php foreach ($products as $p): ?>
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
      <p><?= htmlspecialchars(mb_strimwidth($p['description'], 0, 140, '…'), ENT_QUOTES, 'UTF-8') ?></p>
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


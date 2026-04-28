<?php
$title = 'Admin - Overview';
require_once __DIR__ . '/partials/admin_header.php';
require_once __DIR__ . '/../../backend/repositories/products_repo.php';
require_once __DIR__ . '/../../backend/repositories/orders_repo.php';
require_once __DIR__ . '/../../backend/repositories/users_repo.php';

$products = products_list();
$orders = orders_list_all();
$users = users_list();
?>

<section class="hero hero--compact">
  <h1>Overview</h1>
  <p>Quick stats for your store.</p>
</section>

<div class="grid">
  <article class="card">
    <h3>Products</h3>
    <p class="muted">Total</p>
    <div class="price" style="font-size:26px; margin-top:8px;"><?= count($products) ?></div>
    <div style="margin-top:12px; display:flex; flex-wrap:wrap; gap:8px;">
      <a class="btn btn--small btn--primary" href="<?= htmlspecialchars(url_to('admin/products.php'), ENT_QUOTES, 'UTF-8') ?>">Edit products</a>
      <a class="btn btn--small" href="<?= htmlspecialchars(url_to('admin/product_edit.php'), ENT_QUOTES, 'UTF-8') ?>">Add product</a>
    </div>
  </article>
  <article class="card">
    <h3>Orders</h3>
    <p class="muted">Total</p>
    <div class="price" style="font-size:26px; margin-top:8px;"><?= count($orders) ?></div>
    <div style="margin-top:12px;"><a class="btn btn--small" href="<?= htmlspecialchars(url_to('admin/orders.php'), ENT_QUOTES, 'UTF-8') ?>">View</a></div>
  </article>
  <article class="card">
    <h3>Users</h3>
    <p class="muted">Total</p>
    <div class="price" style="font-size:26px; margin-top:8px;"><?= count($users) ?></div>
    <div style="margin-top:12px;"><a class="btn btn--small" href="<?= htmlspecialchars(url_to('admin/users.php'), ENT_QUOTES, 'UTF-8') ?>">Manage</a></div>
  </article>
</div>

<div class="toolbar" style="margin-top:28px;">
  <div>
    <div class="section-title" style="margin:0;">Edit products</div>
    <div class="muted" style="margin-top:4px;">Jump into a product or open the full list.</div>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a class="btn btn--small btn--primary" href="<?= htmlspecialchars(url_to('admin/products.php'), ENT_QUOTES, 'UTF-8') ?>">All products</a>
    <a class="btn btn--small" href="<?= htmlspecialchars(url_to('admin/product_edit.php'), ENT_QUOTES, 'UTF-8') ?>">Add product</a>
  </div>
</div>

<?php $dashProducts = array_slice($products, 0, 12); ?>
<?php if ($dashProducts): ?>
  <table class="table" style="margin-top:14px;">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Stock</th>
        <th style="width:120px;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($dashProducts as $p): ?>
        <tr>
          <td><?= (int)$p['id'] ?></td>
          <td><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars(number_format((float)$p['price'], 2), ENT_QUOTES, 'UTF-8') ?> €</td>
          <td><?= (int)$p['stock'] ?></td>
          <td>
            <a class="btn btn--small" href="<?= htmlspecialchars(url_to('admin/product_edit.php?id=' . (int)$p['id']), ENT_QUOTES, 'UTF-8') ?>">Edit</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (count($products) > 12): ?>
    <p class="muted" style="margin-top:12px;">
      Showing 12 of <?= count($products) ?>.
      <a href="<?= htmlspecialchars(url_to('admin/products.php'), ENT_QUOTES, 'UTF-8') ?>">View all in Products</a>
    </p>
  <?php endif; ?>
<?php else: ?>
  <p class="muted" style="margin-top:14px;">No products yet.
    <a href="<?= htmlspecialchars(url_to('admin/product_edit.php'), ENT_QUOTES, 'UTF-8') ?>">Add your first product</a>
  </p>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>


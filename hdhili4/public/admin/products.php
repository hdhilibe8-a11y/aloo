<?php
$title = 'Admin - Products';
require_once __DIR__ . '/partials/admin_header.php';
require_once __DIR__ . '/../../backend/repositories/products_repo.php';

$products = products_list();
?>

<div class="toolbar">
  <div>
    <div class="section-title" style="margin:0;">Products</div>
    <div class="muted" style="margin-top:4px;">Add / edit / delete products.</div>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a class="btn btn--small btn--primary" href="<?= htmlspecialchars(url_to('admin/product_edit.php'), ENT_QUOTES, 'UTF-8') ?>">Add product</a>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Price</th>
      <th>Stock</th>
      <th style="width:220px;">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($products as $p): ?>
      <tr>
        <td><?= (int)$p['id'] ?></td>
        <td><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars(number_format((float)$p['price'], 2), ENT_QUOTES, 'UTF-8') ?> €</td>
        <td><?= (int)$p['stock'] ?></td>
        <td>
          <a class="btn btn--small" href="<?= htmlspecialchars(url_to('admin/product_edit.php?id=' . (int)$p['id']), ENT_QUOTES, 'UTF-8') ?>">Edit</a>
          <form method="post" action="<?= htmlspecialchars(public_post_url('api/products_admin_delete.php'), ENT_QUOTES, 'UTF-8') ?>" style="display:inline;">
            <?= csrf_input() ?>
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>" />
            <button class="btn btn--small btn--danger" type="submit" onclick="return confirm('Delete this product?');">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>


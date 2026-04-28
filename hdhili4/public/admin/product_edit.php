<?php
$title = 'Admin - Edit Product';
require_once __DIR__ . '/partials/admin_header.php';
require_once __DIR__ . '/../../backend/repositories/products_repo.php';

$id = (int)($_GET['id'] ?? 0);
$p = $id > 0 ? products_find($id) : null;
if ($id > 0 && !$p) {
  $_SESSION['flash_error'] = 'Product not found.';
  header('Location: ' . url_to('admin/products.php'));
  exit;
}
?>

<div class="toolbar">
  <div>
    <div class="section-title" style="margin:0;"><?= $p ? 'Edit product' : 'Add product' ?></div>
    <div class="muted" style="margin-top:4px;">Use an image URL or leave it empty (demo).</div>
  </div>
  <a class="btn btn--small" href="<?= htmlspecialchars(url_to('admin/products.php'), ENT_QUOTES, 'UTF-8') ?>">Back</a>
</div>

<form method="post" action="<?= htmlspecialchars(public_post_url('api/products_admin_save.php'), ENT_QUOTES, 'UTF-8') ?>" data-validate style="max-width:820px;">
  <?= csrf_input() ?>
  <input type="hidden" name="id" value="<?= (int)($p['id'] ?? 0) ?>" />

  <label>Name</label>
  <input class="input" name="name" data-required value="<?= htmlspecialchars((string)($p['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />

  <label>Description</label>
  <textarea rows="5" class="input" name="description"><?= htmlspecialchars((string)($p['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>

  <div class="row">
    <div>
      <label>Price (€)</label>
      <input class="input" name="price" data-required value="<?= htmlspecialchars((string)($p['price'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="9.90" />
    </div>
    <div>
      <label>Stock</label>
      <input class="input" name="stock" data-required value="<?= htmlspecialchars((string)($p['stock'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>" placeholder="100" />
    </div>
  </div>

  <label>Image URL</label>
  <input class="input" name="image_url" value="<?= htmlspecialchars((string)($p['image_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="https://..." />

  <div class="actions">
    <button class="btn btn--primary" type="submit">Save</button>
  </div>
</form>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>


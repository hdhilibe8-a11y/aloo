<?php
$title = 'Overview - Matériel d’Emballage';
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/../backend/repositories/products_repo.php';
require_once __DIR__ . '/../backend/product_images.php';

$products = products_list();
$u = current_user();
?>

<section class="hero hero--compact">
  <h1 style="margin:0 0 8px; font-size:24px;">Platform overview</h1>
  <p style="margin:0; color:var(--muted);">
    Everything in one place: products, cart, quick access to login/admin, and fast search.
  </p>
  <div class="hero__actions">
    <a class="btn btn--primary" href="<?= htmlspecialchars(url_to('products.php'), ENT_QUOTES, 'UTF-8') ?>">Open catalog</a>
    <a class="btn" href="<?= htmlspecialchars(url_to('cart.php'), ENT_QUOTES, 'UTF-8') ?>">Open cart</a>
    <?php if (!$u): ?>
      <a class="btn" href="<?= htmlspecialchars(url_to('login.php'), ENT_QUOTES, 'UTF-8') ?>">Login</a>
      <a class="btn" href="<?= htmlspecialchars(url_to('register.php'), ENT_QUOTES, 'UTF-8') ?>">Register</a>
    <?php else: ?>
      <?php if (($u['role'] ?? '') === 'admin'): ?>
        <a class="btn" href="<?= htmlspecialchars(url_to('admin/index.php'), ENT_QUOTES, 'UTF-8') ?>">Admin dashboard</a>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<div class="toolbar">
  <div>
    <div class="section-title" style="margin:0;">All products</div>
    <div class="muted" style="margin-top:4px;">Search instantly with JavaScript (no page reload).</div>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
    <input class="input" style="max-width:320px;" placeholder="Search (name/description)..." data-overview-search />
    <span class="badge" data-overview-count><?= count($products) ?></span>
  </div>
</div>

<div class="grid" data-overview-grid>
  <?php foreach ($products as $p): ?>
    <?php
      $img = trim((string)($p['image_url'] ?? ''));
      $name = (string)($p['name'] ?? '');
      $desc = (string)($p['description'] ?? '');
      $search = mb_strtolower($name . ' ' . $desc);
    ?>
    <article class="card" data-search="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
      <div class="card__img">
        <?php if ($img !== ''): ?>
          <img
            src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>"
            alt="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
            onerror="this.closest('.card__img').innerHTML = '<div class=&quot;card__img--ph&quot;>ME <span>image not found</span></div>';"
          />
        <?php else: ?>
          <img
            src="<?= htmlspecialchars(product_image_data_uri($p), ENT_QUOTES, 'UTF-8') ?>"
            alt="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
          />
        <?php endif; ?>
      </div>

      <h3><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h3>
      <p><?= htmlspecialchars(mb_strimwidth($desc, 0, 140, '…'), ENT_QUOTES, 'UTF-8') ?></p>

      <div class="card__meta">
        <div class="price"><?= htmlspecialchars(number_format((float)$p['price'], 2), ENT_QUOTES, 'UTF-8') ?> €</div>
        <div style="display:flex; gap:8px; flex-wrap:wrap; justify-content:flex-end;">
          <a class="btn btn--small" href="<?= htmlspecialchars(url_to('product.php?id=' . (int)$p['id']), ENT_QUOTES, 'UTF-8') ?>">Details</a>
          <a class="btn btn--small btn--primary"
             href="#"
             data-add-to-cart
             data-id="<?= (int)$p['id'] ?>"
             data-name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
             data-price="<?= htmlspecialchars((string)$p['price'], ENT_QUOTES, 'UTF-8') ?>"
          >Add</a>
        </div>
      </div>
      <div class="muted" style="margin-top:10px; font-size:13px;">Stock: <?= (int)$p['stock'] ?></div>
    </article>
  <?php endforeach; ?>
</div>

<script>
  // Minimal JS for instant filtering on the Overview page.
  document.addEventListener('DOMContentLoaded', () => {
    const input = document.querySelector('[data-overview-search]');
    const grid = document.querySelector('[data-overview-grid]');
    const countEl = document.querySelector('[data-overview-count]');
    if (!input || !grid || !countEl) return;

    const cards = Array.from(grid.querySelectorAll('[data-search]'));
    const apply = () => {
      const q = (input.value || '').trim().toLowerCase();
      let visible = 0;
      for (const c of cards) {
        const hay = (c.getAttribute('data-search') || '');
        const ok = q === '' || hay.includes(q);
        c.style.display = ok ? '' : 'none';
        if (ok) visible++;
      }
      countEl.textContent = String(visible);
    };
    input.addEventListener('input', apply);
    apply();
  });
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>


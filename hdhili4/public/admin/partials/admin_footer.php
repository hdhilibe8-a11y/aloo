  </main>
  <footer class="footer">
    <div class="container footer__inner">
      <div>
        <div class="footer__brand">Admin</div>
        <div class="footer__muted">Manage products, orders, and users.</div>
      </div>
      <div class="footer__links">
        <a href="<?= htmlspecialchars(url_to('admin/products.php'), ENT_QUOTES, 'UTF-8') ?>">Products</a>
        <a href="<?= htmlspecialchars(url_to('admin/orders.php'), ENT_QUOTES, 'UTF-8') ?>">Orders</a>
        <a href="<?= htmlspecialchars(url_to('admin/users.php'), ENT_QUOTES, 'UTF-8') ?>">Users</a>
      </div>
    </div>
  </footer>
</body>
</html>


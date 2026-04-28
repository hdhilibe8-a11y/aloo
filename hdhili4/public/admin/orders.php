<?php
$title = 'Admin - Orders';
require_once __DIR__ . '/partials/admin_header.php';
require_once __DIR__ . '/../../backend/repositories/orders_repo.php';

$orders = orders_list_all();
?>

<div class="toolbar">
  <div>
    <div class="section-title" style="margin:0;">Orders</div>
    <div class="muted" style="margin-top:4px;">View orders created from checkout.</div>
  </div>
</div>

<?php if (!$orders): ?>
  <div class="flash">No orders yet.</div>
<?php else: ?>
  <table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Total</th>
        <th>Created at</th>
        <th>Items</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
        <?php $items = order_items_for_order((int)$o['id']); ?>
        <tr>
          <td>#<?= (int)$o['id'] ?></td>
          <td>
            <?= htmlspecialchars($o['name'], ENT_QUOTES, 'UTF-8') ?>
            <div class="muted" style="font-size:12px; margin-top:4px;"><?= htmlspecialchars($o['email'], ENT_QUOTES, 'UTF-8') ?></div>
          </td>
          <td><?= htmlspecialchars(number_format((float)$o['total_price'], 2), ENT_QUOTES, 'UTF-8') ?> €</td>
          <td class="muted"><?= htmlspecialchars((string)$o['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
          <td>
            <?php if (!$items): ?>
              <span class="muted">—</span>
            <?php else: ?>
              <div class="muted" style="font-size:13px; line-height:1.5;">
                <?php foreach ($items as $it): ?>
                  <div><?= (int)$it['quantity'] ?> × <?= htmlspecialchars($it['name'], ENT_QUOTES, 'UTF-8') ?> @ <?= htmlspecialchars(number_format((float)$it['unit_price'], 2), ENT_QUOTES, 'UTF-8') ?> €</div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>


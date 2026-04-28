<?php
$title = 'Admin - Users';
require_once __DIR__ . '/partials/admin_header.php';
require_once __DIR__ . '/../../backend/repositories/users_repo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify_post();
  $id = (int)($_POST['id'] ?? 0);
  $role = (string)($_POST['role'] ?? 'customer');
  if ($id > 0 && in_array($role, ['admin', 'customer'], true)) {
    users_update_role($id, $role);
    $_SESSION['flash_success'] = 'User updated.';
  } else {
    $_SESSION['flash_error'] = 'Invalid user update.';
  }
  header('Location: ' . url_to('admin/users.php'));
  exit;
}

$users = users_list();
?>

<div class="toolbar">
  <div>
    <div class="section-title" style="margin:0;">Users</div>
    <div class="muted" style="margin-top:4px;">Manage roles (admin/customer).</div>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Created</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?= (int)$u['id'] ?></td>
        <td><?= htmlspecialchars($u['name'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><span class="badge"><?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') ?></span></td>
        <td class="muted"><?= htmlspecialchars((string)$u['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
        <td>
          <form method="post" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
            <?= csrf_input() ?>
            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>" />
            <select name="role" style="max-width:160px;">
              <option value="customer" <?= ($u['role'] === 'customer') ? 'selected' : '' ?>>customer</option>
              <option value="admin" <?= ($u['role'] === 'admin') ? 'selected' : '' ?>>admin</option>
            </select>
            <button class="btn btn--small" type="submit">Save</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>


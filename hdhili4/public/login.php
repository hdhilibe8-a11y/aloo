<?php
$title = 'Login - Matériel d’Emballage';
require_once __DIR__ . '/partials/header.php';

// If already logged in, don't show login form again.
if (is_logged_in()) {
  $u = current_user();
  if (($u['role'] ?? '') === 'admin') {
    header('Location: ' . url_to('admin/index.php'));
  } else {
    header('Location: ' . url_to('index.php'));
  }
  exit;
}

$next = trim((string)($_GET['next'] ?? ''));
?>

<div class="hero hero--compact">
  <h1>Login</h1>
  <p>Access your account to place orders.</p>
</div>

<form method="post" action="<?= htmlspecialchars(public_post_url('api/login.php'), ENT_QUOTES, 'UTF-8') ?>" data-validate style="max-width:520px; margin-top:16px;">
  <?= csrf_input() ?>
  <input type="hidden" name="next" value="<?= htmlspecialchars($next, ENT_QUOTES, 'UTF-8') ?>" />
  <label>Email</label>
  <input class="input" type="email" name="email" data-required placeholder="you@example.com" />

  <label>Password</label>
  <input class="input" type="password" name="password" data-required placeholder="••••••••" />

  <div class="actions">
    <button class="btn btn--primary" type="submit">Login</button>
    <a class="btn" href="<?= htmlspecialchars(url_to('register.php'), ENT_QUOTES, 'UTF-8') ?>">Create account</a>
  </div>

  <div class="flash" style="margin-top:14px;">
    <div class="muted">Demo admin: <strong>admin@demo.local</strong> / <strong>Admin@12345</strong></div>
  </div>
</form>

<?php require_once __DIR__ . '/partials/footer.php'; ?>


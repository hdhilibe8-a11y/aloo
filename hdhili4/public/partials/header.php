<?php
require_once __DIR__ . '/../../backend/auth.php';
require_once __DIR__ . '/../../backend/csrf.php';

ensure_session_started();
$u = current_user();
$title = $title ?? app_config()['app']['name'] ?? "Matériel d’Emballage";
csrf_token();
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(url_to('assets/css/styles.css'), ENT_QUOTES, 'UTF-8') ?>" />
  <script defer src="<?= htmlspecialchars(url_to('assets/js/app.js'), ENT_QUOTES, 'UTF-8') ?>"></script>
  <script defer src="<?= htmlspecialchars(url_to('assets/js/cart.js'), ENT_QUOTES, 'UTF-8') ?>"></script>
</head>
<body>
  <header class="topbar">
    <div class="container topbar__inner">
      <a class="brand" href="<?= htmlspecialchars(url_to('index.php'), ENT_QUOTES, 'UTF-8') ?>">
        <span class="brand__logo">ME</span>
        <span class="brand__name">Matériel d’Emballage</span>
      </a>

      <nav class="nav">
        <a href="<?= htmlspecialchars(url_to('index.php'), ENT_QUOTES, 'UTF-8') ?>">Home</a>
        <a href="<?= htmlspecialchars(url_to('overview.php'), ENT_QUOTES, 'UTF-8') ?>">Overview</a>
        <a href="<?= htmlspecialchars(url_to('products.php'), ENT_QUOTES, 'UTF-8') ?>">Products</a>
        <a href="<?= htmlspecialchars(url_to('about.php'), ENT_QUOTES, 'UTF-8') ?>">About</a>
        <a href="<?= htmlspecialchars(url_to('contact.php'), ENT_QUOTES, 'UTF-8') ?>">Contact</a>
        <a class="nav__cart" href="<?= htmlspecialchars(url_to('cart.php'), ENT_QUOTES, 'UTF-8') ?>">
          Cart <span class="badge" data-cart-count>0</span>
        </a>
        <?php if ($u): ?>
          <?php if (($u['role'] ?? '') === 'admin'): ?>
            <a class="nav__admin" href="<?= htmlspecialchars(url_to('admin/index.php'), ENT_QUOTES, 'UTF-8') ?>">Admin</a>
          <?php endif; ?>
          <span class="nav__user">Hi, <?= htmlspecialchars($u['name'] ?? 'User', ENT_QUOTES, 'UTF-8') ?></span>
          <a href="<?= htmlspecialchars(url_to('logout.php'), ENT_QUOTES, 'UTF-8') ?>">Logout</a>
        <?php else: ?>
          <a href="<?= htmlspecialchars(url_to('login.php'), ENT_QUOTES, 'UTF-8') ?>">Login</a>
          <a class="btn btn--small" href="<?= htmlspecialchars(url_to('register.php'), ENT_QUOTES, 'UTF-8') ?>">Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php if (!empty($_SESSION['flash_success'])): ?>
      <div class="flash flash--success"><?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?></div>
      <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
      <div class="flash flash--error"><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></div>
      <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>


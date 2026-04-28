<?php
require_once __DIR__ . '/../../../backend/auth.php';
require_once __DIR__ . '/../../../backend/csrf.php';

ensure_session_started();
require_admin();

$title = $title ?? 'Admin - Matériel d’Emballage';
csrf_token();
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(url_to('assets/css/styles.css'), ENT_QUOTES, 'UTF-8') ?>" />
  <script defer src="<?= htmlspecialchars(url_to('assets/js/cart.js'), ENT_QUOTES, 'UTF-8') ?>"></script>
</head>
<body>
  <header class="topbar">
    <div class="container topbar__inner">
      <a class="brand" href="<?= htmlspecialchars(url_to('admin/index.php'), ENT_QUOTES, 'UTF-8') ?>">
        <span class="brand__logo">A</span>
        <span class="brand__name">Admin Dashboard</span>
      </a>
      <nav class="nav">
        <a href="<?= htmlspecialchars(url_to('admin/index.php'), ENT_QUOTES, 'UTF-8') ?>">Overview</a>
        <a href="<?= htmlspecialchars(url_to('admin/products.php'), ENT_QUOTES, 'UTF-8') ?>">Products</a>
        <a href="<?= htmlspecialchars(url_to('admin/orders.php'), ENT_QUOTES, 'UTF-8') ?>">Orders</a>
        <a href="<?= htmlspecialchars(url_to('admin/users.php'), ENT_QUOTES, 'UTF-8') ?>">Users</a>
        <a href="<?= htmlspecialchars(url_to('index.php'), ENT_QUOTES, 'UTF-8') ?>">Store</a>
        <a href="<?= htmlspecialchars(url_to('logout.php'), ENT_QUOTES, 'UTF-8') ?>">Logout</a>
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


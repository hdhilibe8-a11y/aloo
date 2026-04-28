<?php
$title = 'About - Matériel d’Emballage';
require_once __DIR__ . '/partials/header.php';
?>

<section class="hero hero--compact">
  <h1 style="margin:0 0 8px; font-size:24px;">About</h1>
  <p style="margin:0; color:var(--muted);">
    Matériel d’Emballage is a sample full-stack platform demonstrating an e-commerce flow
    (catalog → cart → checkout) plus an admin dashboard (products, orders, users).
  </p>
</section>

<div class="grid">
  <article class="card">
    <h3>Tech stack</h3>
    <p>Frontend: HTML + CSS + JavaScript. Backend: PHP (PDO). Database: PostgreSQL (pgAdmin).</p>
  </article>
  <article class="card">
    <h3>Security basics</h3>
    <p>Prepared statements, password hashing, role checks, and CSRF tokens on POST forms.</p>
  </article>
  <article class="card">
    <h3>Local-first</h3>
    <p>Designed to run locally on XAMPP for learning and demos.</p>
  </article>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>


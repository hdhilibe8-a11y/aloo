<?php
$title = 'Register - Matériel d’Emballage';
require_once __DIR__ . '/partials/header.php';
?>

<div class="hero hero--compact">
  <h1>Register</h1>
  <p>Create a customer account.</p>
</div>

<form method="post" action="<?= htmlspecialchars(public_post_url('api/register.php'), ENT_QUOTES, 'UTF-8') ?>" data-validate style="max-width:620px; margin-top:16px;">
  <?= csrf_input() ?>

  <div class="row">
    <div>
      <label>Name</label>
      <input class="input" name="name" data-required placeholder="Your name" />
    </div>
    <div>
      <label>Email</label>
      <input class="input" type="email" name="email" data-required placeholder="you@example.com" />
    </div>
  </div>

  <label>Password</label>
  <input class="input" type="password" name="password" data-required placeholder="At least 8 characters" />

  <div class="actions">
    <button class="btn btn--primary" type="submit">Create account</button>
    <a class="btn" href="<?= htmlspecialchars(url_to('login.php'), ENT_QUOTES, 'UTF-8') ?>">Already have an account?</a>
  </div>
</form>

<?php require_once __DIR__ . '/partials/footer.php'; ?>


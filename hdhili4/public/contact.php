<?php
$title = 'Contact - Matériel d’Emballage';
require_once __DIR__ . '/partials/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify_post();
  $name = trim((string)($_POST['name'] ?? ''));
  $email = trim((string)($_POST['email'] ?? ''));
  $message = trim((string)($_POST['message'] ?? ''));
  if ($name === '' || $email === '' || $message === '') {
    $_SESSION['flash_error'] = 'Please fill all fields.';
  } else {
    // Demo-only: no email sending. We just show a success message.
    $_SESSION['flash_success'] = 'Thanks! Your message was received (demo).';
  }
  header('Location: ' . url_to('contact.php'));
  exit;
}
?>

<div class="hero hero--compact">
  <h1>Contact</h1>
  <p>Send us a message (demo form).</p>
</div>

<form method="post" data-validate style="max-width:720px; margin-top:16px;">
  <?= csrf_input() ?>
  <div class="row">
    <div>
      <label>Name</label>
      <input class="input" name="name" data-required placeholder="Your name" />
    </div>
    <div>
      <label>Email</label>
      <input class="input" name="email" type="email" data-required placeholder="you@example.com" />
    </div>
  </div>

  <label>Message</label>
  <textarea rows="6" name="message" class="input" data-required placeholder="How can we help?"></textarea>

  <div class="actions">
    <button class="btn btn--primary" type="submit">Send</button>
  </div>
</form>

<?php require_once __DIR__ . '/partials/footer.php'; ?>


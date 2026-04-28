<?php

require_once __DIR__ . '/../csrf.php';
require_once __DIR__ . '/../validation.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../repositories/users_repo.php';

ensure_session_started();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

csrf_verify_post();

$name = v_trim($_POST['name'] ?? '');
$email = v_trim($_POST['email'] ?? '');
$password = (string)($_POST['password'] ?? '');

$errors = [];
if (!v_required($name)) $errors[] = 'Name is required.';
if (!v_required($email) || !v_email($email)) $errors[] = 'Valid email is required.';
if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';

if ($errors) {
    $_SESSION['flash_error'] = implode(' ', $errors);
    header('Location: ' . url_to('register.php'));
    exit;
}

if (users_find_by_email($email)) {
    $_SESSION['flash_error'] = 'Email already registered.';
    header('Location: ' . url_to('register.php'));
    exit;
}

$id = users_create($name, $email, $password, 'customer');
login_user_by_id($id);

$_SESSION['flash_success'] = 'Account created. Welcome!';
header('Location: ' . url_to('index.php'));
exit;


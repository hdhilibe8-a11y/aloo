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

$email = v_trim($_POST['email'] ?? '');
$password = (string)($_POST['password'] ?? '');
$next = v_trim($_POST['next'] ?? '');

$nextQ = ($next !== '') ? ('?next=' . rawurlencode($next)) : '';

if (!v_required($email) || !v_email($email) || $password === '') {
    $_SESSION['flash_error'] = 'Invalid credentials.';
    header('Location: ' . url_to('login.php') . $nextQ);
    exit;
}

$u = users_find_by_email($email);
if (!$u || !password_verify($password, (string)$u['password_hash'])) {
    $_SESSION['flash_error'] = 'Invalid credentials.';
    header('Location: ' . url_to('login.php') . $nextQ);
    exit;
}

login_user_by_id((int)$u['id']);
$_SESSION['flash_success'] = 'Logged in successfully.';

// Optional post-login redirect (only allow local public paths).
if ($next !== '') {
    // Disallow absolute URLs and path traversal.
    if (!str_contains($next, '://') && !str_starts_with($next, '//') && !str_contains($next, '\\') && !str_contains($next, '..')) {
        $nextPath = ltrim($next, '/');
        // For consistency, keep redirects within the public area.
        header('Location: ' . url_to($nextPath));
        exit;
    }
}

// If admin, land in admin dashboard.
if (($u['role'] ?? '') === 'admin') {
    header('Location: ' . url_to('admin/index.php'));
    exit;
}

header('Location: ' . url_to('index.php'));
exit;


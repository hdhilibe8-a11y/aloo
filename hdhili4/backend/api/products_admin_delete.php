<?php

require_once __DIR__ . '/../csrf.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../repositories/products_repo.php';

ensure_session_started();
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

csrf_verify_post();

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['flash_error'] = 'Invalid product.';
    header('Location: ' . url_to('admin/products.php'));
    exit;
}

try {
    products_delete($id);
    $_SESSION['flash_success'] = 'Product deleted.';
} catch (Throwable $e) {
    $_SESSION['flash_error'] = 'Delete failed: ' . $e->getMessage();
}

header('Location: ' . url_to('admin/products.php'));
exit;


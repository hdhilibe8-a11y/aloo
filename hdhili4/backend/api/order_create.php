<?php

require_once __DIR__ . '/../csrf.php';
require_once __DIR__ . '/../validation.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../repositories/orders_repo.php';

ensure_session_started();
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

csrf_verify_post();

$raw = (string)($_POST['cart_json'] ?? '');
if ($raw === '') {
    $_SESSION['flash_error'] = 'Cart is empty.';
    header('Location: ' . url_to('cart.php'));
    exit;
}

$decoded = json_decode($raw, true);
if (!is_array($decoded)) {
    $_SESSION['flash_error'] = 'Invalid cart data.';
    header('Location: ' . url_to('cart.php'));
    exit;
}

$items = [];
foreach ($decoded as $row) {
    $pid = (int)($row['id'] ?? 0);
    $qty = (int)($row['qty'] ?? 0);
    if ($pid > 0 && $qty > 0) {
        $items[] = ['product_id' => $pid, 'quantity' => $qty];
    }
}

if (!$items) {
    $_SESSION['flash_error'] = 'Cart is empty.';
    header('Location: ' . url_to('cart.php'));
    exit;
}

try {
    $u = current_user();
    $orderId = orders_create((int)$u['id'], $items);
    $_SESSION['flash_success'] = 'Order created successfully. Order #' . $orderId;
    header('Location: ' . url_to('index.php'));
    exit;
} catch (Throwable $e) {
    $_SESSION['flash_error'] = 'Checkout failed: ' . $e->getMessage();
    header('Location: ' . url_to('cart.php'));
    exit;
}


<?php

require_once __DIR__ . '/../csrf.php';
require_once __DIR__ . '/../validation.php';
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
$name = v_trim($_POST['name'] ?? '');
$description = v_trim($_POST['description'] ?? '');
$priceStr = v_trim($_POST['price'] ?? '');
$stockStr = v_trim($_POST['stock'] ?? '');
$imageUrl = v_trim($_POST['image_url'] ?? '');

$errors = [];
if (!v_required($name)) $errors[] = 'Name is required.';
if ($priceStr === '' || !v_money($priceStr)) $errors[] = 'Valid price is required.';
if ($stockStr === '' || !v_int($stockStr) || (int)$stockStr < 0) $errors[] = 'Valid stock is required.';

if ($errors) {
    $_SESSION['flash_error'] = implode(' ', $errors);
    $dest = $id > 0 ? url_to('admin/product_edit.php?id=' . $id) : url_to('admin/product_edit.php');
    header('Location: ' . $dest);
    exit;
}

try {
    if ($id > 0) {
        products_update($id, $name, $description, (float)$priceStr, (int)$stockStr, $imageUrl);
        $_SESSION['flash_success'] = 'Product updated.';
    } else {
        $newId = products_create($name, $description, (float)$priceStr, (int)$stockStr, $imageUrl);
        $_SESSION['flash_success'] = 'Product created (#' . $newId . ').';
    }
    header('Location: ' . url_to('admin/products.php'));
    exit;
} catch (Throwable $e) {
    $_SESSION['flash_error'] = 'Save failed: ' . $e->getMessage();
    $dest = $id > 0 ? url_to('admin/product_edit.php?id=' . $id) : url_to('admin/product_edit.php');
    header('Location: ' . $dest);
    exit;
}


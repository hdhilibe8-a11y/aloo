<?php

require_once __DIR__ . '/auth.php';

const ME_CSRF_COOKIE = 'ME_CSRF';

function csrf_sync_mirror_cookie(string $token): void
{
    if (PHP_SAPI === 'cli' || headers_sent()) {
        return;
    }
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    setcookie(ME_CSRF_COOKIE, $token, [
        'expires' => 0,
        'path' => app_cookie_path(),
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function csrf_token(): string
{
    ensure_session_started();
    if (!isset($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    $t = $_SESSION['_csrf'];
    csrf_sync_mirror_cookie($t);
    return $t;
}

function csrf_input(): string
{
    $t = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
    return '<input type="hidden" name="_csrf" value="' . $t . '">';
}

function csrf_verify_post(): void
{
    ensure_session_started();
    $sessionToken = $_SESSION['_csrf'] ?? null;
    $cookieToken = $_COOKIE[ME_CSRF_COOKIE] ?? null;
    $posted = $_POST['_csrf'] ?? '';
    if (!is_string($posted)) {
        http_response_code(419);
        echo 'Invalid CSRF token.';
        exit;
    }
    $posted = trim($posted);
    if ($posted === '') {
        http_response_code(419);
        echo 'Invalid CSRF token.';
        exit;
    }

    $ok = false;
    if (is_string($sessionToken) && $sessionToken !== '' && hash_equals($sessionToken, $posted)) {
        $ok = true;
    }
    if (!$ok && is_string($cookieToken) && $cookieToken !== '' && hash_equals($cookieToken, $posted)) {
        $_SESSION['_csrf'] = $posted;
        $ok = true;
    }

    if (!$ok) {
        http_response_code(419);
        echo 'Invalid CSRF token. Reload the page and try again.';
        exit;
    }

    csrf_sync_mirror_cookie($posted);
}


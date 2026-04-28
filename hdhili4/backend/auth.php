<?php

require_once __DIR__ . '/db.php';

/** True when the browser Host is local loopback (dev). */
function request_host_is_loopback(): bool
{
    $host = (string)($_SERVER['HTTP_HOST'] ?? '');
    if ($host === '') {
        return false;
    }
    $lower = strtolower($host);
    if (str_starts_with($lower, 'localhost')) {
        return true;
    }
    if (str_starts_with($lower, '127.0.0.1')) {
        return true;
    }
    return str_starts_with($host, '[::1]');
}

/**
 * Normalize loopback hostname to "localhost" so the session cookie is always
 * the same (127.0.0.1 and localhost would otherwise use separate cookies).
 * Only GET/HEAD — never redirect POST or the form body would be lost.
 */
function redirect_loopback_host_to_localhost(): void
{
    if (PHP_SAPI === 'cli') {
        return;
    }
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method !== 'GET' && $method !== 'HEAD') {
        return;
    }
    $host = (string)($_SERVER['HTTP_HOST'] ?? '');
    if ($host === '') {
        return;
    }
    $newHost = null;
    if (str_starts_with(strtolower($host), '127.0.0.1')) {
        $newHost = 'localhost' . substr($host, strlen('127.0.0.1'));
    } elseif (str_starts_with($host, '[::1]')) {
        $newHost = 'localhost' . substr($host, strlen('[::1]'));
    }
    if ($newHost === null || $newHost === $host) {
        return;
    }
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $https ? 'https' : 'http';
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    header('Location: ' . $scheme . '://' . $newHost . $uri, true, 302);
    exit;
}

function app_config(): array
{
    static $config = null;
    if (is_array($config)) return $config;
    $config = require __DIR__ . '/config.php';
    return $config;
}

/**
 * When `app.base_path` is empty, infer `/…/public` from SCRIPT_NAME so XAMPP
 * URLs like /hdhili4/public/login.php still resolve /hdhili4/public/api/… .
 */
function inferred_public_base_path(): string
{
    $sn = (string)($_SERVER['SCRIPT_NAME'] ?? '');
    if ($sn !== '' && preg_match('#^(.+)/public/#', $sn, $m)) {
        return rtrim($m[1] . '/public', '/');
    }
    return '';
}

/** URL path prefix for cookies and url_to() (no trailing slash, empty = site root). */
function base_path(): string
{
    $config = app_config();
    $bp = trim((string)($config['app']['base_path'] ?? ''));
    if ($bp !== '') {
        return rtrim($bp, '/');
    }
    $inferred = inferred_public_base_path();
    return $inferred === '' ? '' : rtrim($inferred, '/');
}

/** Session / CSRF mirror cookie path (always ends with /). */
function app_cookie_path(): string
{
    $bp = base_path();
    return ($bp === '') ? '/' : (rtrim($bp, '/') . '/');
}

function ensure_session_started(): void
{
    if (PHP_SAPI !== 'cli') {
        redirect_loopback_host_to_localhost();
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $config = app_config();
    session_name($config['app']['session_name'] ?? 'PHPSESSID');

    $cookiePath = app_cookie_path();
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookiePath,
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function current_user(): ?array
{
    ensure_session_started();
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function url_to(string $pathFromPublic): string
{
    return base_path() . '/' . ltrim($pathFromPublic, '/');
}

/** Full URL for POST forms so the target always matches the current Host (avoids CSRF/session splits). */
function public_post_url(string $pathFromPublic): string
{
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $https ? 'https' : 'http';
    $host = (string)($_SERVER['HTTP_HOST'] ?? 'localhost');
    return $scheme . '://' . $host . url_to($pathFromPublic);
}

/**
 * Path relative to public/ for ?next= (e.g. admin/index.php), safe for redirects.
 */
function public_script_path_for_next_redirect(): string
{
    $script = (string)($_SERVER['SCRIPT_NAME'] ?? '');
    if ($script === '') {
        return '';
    }
    $rel = ltrim($script, '/');
    $bp = base_path();
    if ($bp !== '') {
        $bpTrim = ltrim($bp, '/');
        $prefix = ($bpTrim === '') ? '' : ($bpTrim . '/');
        if ($prefix !== '' && str_starts_with($rel, $prefix)) {
            $rel = substr($rel, strlen($prefix));
        }
    }
    if ($rel === '' || str_contains($rel, '..') || str_contains($rel, '\\')) {
        return '';
    }
    return $rel;
}

function require_login(): void
{
    if (is_logged_in()) {
        return;
    }
    $rel = public_script_path_for_next_redirect();
    $loc = url_to('login.php');
    if ($rel !== '') {
        $loc .= '?next=' . rawurlencode($rel);
    }
    header('Location: ' . $loc);
    exit;
}

function is_admin(): bool
{
    $u = current_user();
    return $u && ($u['role'] ?? '') === 'admin';
}

function require_admin(): void
{
    require_login();
    if (is_admin()) {
        return;
    }
    http_response_code(403);
    $store = htmlspecialchars(url_to('index.php'), ENT_QUOTES, 'UTF-8');
    $logout = htmlspecialchars(url_to('logout.php'), ENT_QUOTES, 'UTF-8');
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/><title>Admin — accès refusé</title>';
    echo '<style>body{font-family:system-ui,sans-serif;background:#0b1220;color:#e5e7eb;margin:0;padding:32px;}a{color:#60a5fa;}</style></head><body>';
    echo '<h1>Accès refusé</h1><p>Cette zone est réservée aux administrateurs.</p>';
    echo '<p><a href="' . $store . '">Retour à la boutique</a> · <a href="' . $logout . '">Se déconnecter</a></p></body></html>';
    exit;
}

function login_user_by_id(int $userId): void
{
    ensure_session_started();
    $stmt = db()->prepare('SELECT id, name, email, role FROM users WHERE id = :id');
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch();
    if (!$user) {
        throw new RuntimeException('User not found.');
    }
    $_SESSION['user'] = $user;
}

function logout_user(): void
{
    require_once __DIR__ . '/csrf.php';
    ensure_session_started();
    $_SESSION = [];
    $path = app_cookie_path();
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    if (!headers_sent()) {
        setcookie(ME_CSRF_COOKIE, '', [
            'expires' => time() - 3600,
            'path' => $path,
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    session_destroy();
}


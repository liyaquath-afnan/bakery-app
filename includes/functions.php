<?php

if (session_status() === PHP_SESSION_NONE) {
    $sessionPath = dirname(__DIR__) . '/storage/sessions';

    if (is_dir($sessionPath) && is_writable($sessionPath)) {
        session_save_path($sessionPath);
    }

    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    if (!headers_sent()) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    session_start();
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function app_base_path()
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $parts = array_values(array_filter(explode('/', trim($scriptName, '/'))));

    $rootDirs = ['admin', 'assets', 'auth', 'config', 'includes', 'user'];

    if (!$parts || strpos($parts[0], '.') !== false || in_array($parts[0], $rootDirs, true)) {
        return '';
    }

    return '/' . $parts[0];
}

function app_url($path = '')
{
    $base = app_base_path();
    $path = ltrim((string) $path, '/');

    return $base . ($path !== '' ? '/' . $path : '/');
}

function redirect_to($path)
{
    header('Location: ' . app_url($path));
    exit;
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function home_path_for($user = null)
{
    $user = $user ?: current_user();

    if (!$user) {
        return 'index.php';
    }

    return ($user['role'] ?? '') === 'admin' ? 'admin/dashboard.php' : 'user/home.php';
}

function active_class($path)
{
    $currentScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

    return substr($currentScript, -strlen($path)) === $path ? ' active' : '';
}

function require_guest()
{
    if (current_user()) {
        redirect_to(home_path_for());
    }
}

function require_role($role)
{
    $user = current_user();

    if (!$user) {
        flash('error', 'Please log in to continue.');
        redirect_to('auth/login.php');
    }

    if (($user['role'] ?? '') !== $role) {
        flash('error', 'You do not have access to that page.');
        redirect_to(home_path_for($user));
    }
}

function flash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function consume_flash()
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf()
{
    $token = $_POST['csrf_token'] ?? '';

    return is_string($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function require_valid_csrf($redirectPath)
{
    if (!verify_csrf()) {
        flash('error', 'The form expired. Please try again.');
        redirect_to($redirectPath);
    }
}

function is_post()
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function format_money($amount)
{
    return 'Rs. ' . number_format((float) $amount, 2);
}

function cart_count()
{
    $cart = sanitize_cart();
    $count = 0;

    foreach ($cart as $quantity) {
        $count += (int) $quantity;
    }

    return $count;
}

function normalize_quantity($quantity)
{
    $quantity = filter_var($quantity, FILTER_VALIDATE_INT, [
        'options' => [
            'min_range' => 1,
            'max_range' => 99,
        ],
    ]);

    return $quantity ?: 1;
}

function sanitize_cart()
{
    $cart = $_SESSION['cart'] ?? [];
    $normalized = [];

    foreach ($cart as $key => $value) {
        if (is_array($value)) {
            $productId = (int) ($value['id'] ?? 0);
            $quantity = normalize_quantity($value['qty'] ?? 1);
        } else {
            $productId = (int) $key;
            $quantity = normalize_quantity($value);
        }

        if ($productId > 0) {
            $normalized[$productId] = min(99, (int) ($normalized[$productId] ?? 0) + $quantity);
        }
    }

    $_SESSION['cart'] = $normalized;

    return $normalized;
}

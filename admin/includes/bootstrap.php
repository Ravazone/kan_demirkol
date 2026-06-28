<?php

$adminConfig = require __DIR__ . '/config.php';

define('ADMIN_ROOT', dirname(__DIR__));
define('SITE_ROOT', is_string($adminConfig['site_root'] ?? null) && is_dir($adminConfig['site_root'])
    ? $adminConfig['site_root']
    : dirname(ADMIN_ROOT));
define('ADMIN_CONFIG', $adminConfig);

session_name($adminConfig['session_name']);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once SITE_ROOT . '/includes/storage.php';
require_once __DIR__ . '/seed.php';
require_once __DIR__ . '/routes.php';

seed_site_data_if_empty();

function admin_config(): array
{
    return ADMIN_CONFIG;
}

function admin_url(string $path = ''): string
{
    if ($path === '') {
        return admin_route('index');
    }

    $legacy = admin_legacy_route_map();

    if (isset($legacy[$path])) {
        return admin_route($legacy[$path]);
    }

    return admin_base() . '/' . ltrim($path, '/');
}

function admin_asset(string $path): string
{
    return admin_url('assets/' . ltrim($path, '/'));
}

function site_public_url(string $path = ''): string
{
    $config = admin_config();
    $base = rtrim($config['site_url'] ?? '../', '/');

    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }

    return $base . '/' . ltrim($path, '/');
}

function admin_csrf_token(): string
{
    if (empty($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['admin_csrf'];
}

function admin_verify_csrf(?string $token): bool
{
    if (admin_auth_disabled()) {
        return true;
    }

    return is_string($token) && isset($_SESSION['admin_csrf']) && hash_equals($_SESSION['admin_csrf'], $token);
}

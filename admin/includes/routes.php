<?php

function admin_is_subdomain_host(): bool
{
    static $isSubdomain = null;

    if ($isSubdomain !== null) {
        return $isSubdomain;
    }

    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $host = preg_replace('/:\d+$/', '', $host) ?? $host;
    $configuredHosts = admin_config()['admin_hosts'] ?? ['admin.kandemirkol.com'];

    foreach ((array) $configuredHosts as $configuredHost) {
        $configuredHost = strtolower(trim((string) $configuredHost));

        if ($configuredHost !== '' && $host === $configuredHost) {
            $isSubdomain = true;

            return true;
        }
    }

    $isSubdomain = str_starts_with($host, 'admin.');

    return $isSubdomain;
}

function admin_base(): string
{
    static $base = null;

    if ($base !== null) {
        return $base;
    }

    if (admin_is_subdomain_host()) {
        $base = '';

        return $base;
    }

    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/admin')), '/');

    if ($base === '' || $base === '.') {
        $base = '/admin';
    }

    return $base;
}

function admin_routes(): array
{
    return [
        'index' => '',
        'home' => 'slider',
        'about' => 'hakkimda',
        'posts' => 'yazilar',
        'works' => 'eserlerim',
        'events' => 'etkinlikler',
        'notebook' => 'defterimden',
        'recommendations' => 'oneriler',
        'contact' => 'iletisim',
        'login' => 'giris',
        'logout' => 'cikis',
        'account' => 'hesap',
        'api.save' => 'api/kaydet',
        'api.upload' => 'api/yukle',
    ];
}

function admin_legacy_route_map(): array
{
    return [
        'index.php' => 'index',
        'home.php' => 'home',
        'about.php' => 'about',
        'posts.php' => 'posts',
        'works.php' => 'works',
        'events.php' => 'events',
        'notebook.php' => 'notebook',
        'recommendations.php' => 'recommendations',
        'contact.php' => 'contact',
        'login.php' => 'login',
        'logout.php' => 'logout',
        'account.php' => 'account',
        'api/save.php' => 'api.save',
        'api/upload.php' => 'api.upload',
    ];
}

function admin_route(string $name = 'index'): string
{
    $routes = admin_routes();
    $path = $routes[$name] ?? null;

    if ($path === null) {
        return admin_base() . '/' . ltrim($name, '/');
    }

    $base = admin_base();

    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }

    if ($base === '') {
        return '/' . ltrim($path, '/');
    }

    return $base . '/' . ltrim($path, '/');
}

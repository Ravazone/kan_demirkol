<?php

function admin_base(): string
{
    static $base = null;

    if ($base !== null) {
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
        return $base . '/';
    }

    return $base . '/' . $path;
}

<?php
/**
 * Site kök yolu ve URL yardımcıları.
 */
function site_base(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = dirname($script);

    if ($dir === '/' || $dir === '.') {
        return '';
    }

    return rtrim($dir, '/');
}

function asset(string $path): string
{
    return site_base() . '/' . ltrim($path, '/');
}

function media_asset(string $path, string $fallback = 'assets/images/book-cover.jpg'): string
{
    $path = ltrim(str_replace('\\', '/', trim($path)), '/');

    if ($path === '') {
        return asset($fallback);
    }

    $root = defined('SITE_ROOT') ? SITE_ROOT : dirname(__DIR__);
    $full = $root . '/' . $path;

    if (!is_file($full)) {
        return asset($fallback);
    }

    return asset($path);
}

/** Türkçe karakter desteğiyle büyük harf */
function turkishUpper(string $text): string
{
    $text = str_replace(['i', 'ı'], ['İ', 'I'], $text);

    return mb_strtoupper($text, 'UTF-8');
}

/**
 * Temiz sayfa URL'leri üretir.
 *
 * route('home')     → /
 * route('about')    → /hakkimda
 * route('post', 'gece-yazi-ve-kahve') → /yazilar/gece-yazi-ve-kahve
 */
function route(string $name = 'home', ?string $param = null): string
{
    $base = site_base();

    if ($name === 'work' && $param !== null && $param !== '') {
        return $base . '/eserlerim/' . rawurlencode($param);
    }

    if ($name === 'post' && $param !== null && $param !== '') {
        return $base . '/yazilar/' . rawurlencode($param);
    }

    if ($name === 'film' && $param !== null && $param !== '') {
        return $base . '/oneriler/film/' . rawurlencode($param);
    }

    if ($name === 'book' && $param !== null && $param !== '') {
        return $base . '/oneriler/kitap/' . rawurlencode($param);
    }

    if ($name === 'event' && $param !== null && $param !== '') {
        return $base . '/etkinlikler/' . rawurlencode($param);
    }

    $paths = [
        'home'     => '',
        'about'    => '/hakkimda',
        'posts'    => '/yazilar',
        'works'    => '/eserlerim',
        'notebook' => '/defterimden',
        'events'   => '/etkinlikler',
        'recommendations' => '/oneriler',
        'contact'  => '/iletisim',
    ];

    $path = $paths[$name] ?? '';

    if ($path === '' && $base === '') {
        return '/';
    }

    return $base . $path;
}

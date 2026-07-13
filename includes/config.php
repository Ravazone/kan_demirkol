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

function media_asset_exists(string $path): bool
{
    $path = ltrim(str_replace('\\', '/', trim($path)), '/');

    if ($path === '') {
        return false;
    }

    $root = defined('SITE_ROOT') ? SITE_ROOT : dirname(__DIR__);

    return is_file($root . '/' . $path);
}

function render_media_cover(string $path, string $alt, string $wrapperClass = 'media-cover', bool $lightbox = false): void
{
    if (media_asset_exists($path)) {
        $src = media_asset($path);
        $class = htmlspecialchars($wrapperClass, ENT_QUOTES, 'UTF-8');
        $srcAttr = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
        $altAttr = htmlspecialchars($alt, ENT_QUOTES, 'UTF-8');

        if ($lightbox) {
            echo '<button type="button" class="' . $class . ' media-lightbox-trigger" data-lightbox-type="image" data-lightbox-src="' . $srcAttr . '" data-lightbox-thumb="' . $srcAttr . '" aria-label="Görseli büyüt">';
        } else {
            echo '<div class="' . $class . '">';
        }

        echo '<img src="' . $srcAttr . '" alt="' . $altAttr . '">';

        echo $lightbox ? '</button>' : '</div>';

        return;
    }

    echo '<div class="' . htmlspecialchars($wrapperClass, ENT_QUOTES, 'UTF-8') . ' media-cover--empty">';
    echo '<span class="media-cover-placeholder">Henüz görsel eklenmemiş</span>';
    echo '</div>';
}

function render_media_lightbox(): void
{
    ?>
    <div class="media-lightbox" data-media-lightbox hidden aria-hidden="true">
        <div class="media-lightbox-backdrop" data-lightbox-close></div>
        <div class="media-lightbox-dialog" role="dialog" aria-modal="true" aria-label="Medya önizleme">
            <button type="button" class="media-lightbox-close" data-lightbox-close aria-label="Kapat">×</button>
            <button type="button" class="media-lightbox-nav media-lightbox-nav--prev" data-lightbox-prev aria-label="Önceki görsel" hidden>‹</button>
            <button type="button" class="media-lightbox-nav media-lightbox-nav--next" data-lightbox-next aria-label="Sonraki görsel" hidden>›</button>
            <div class="media-lightbox-stage">
                <div class="media-lightbox-content" data-lightbox-content></div>
                <div class="media-lightbox-thumbs" data-lightbox-thumbs hidden></div>
            </div>
        </div>
    </div>
    <?php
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

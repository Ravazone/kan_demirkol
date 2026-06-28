<?php

function storage_dir(): string
{
    if (defined('SITE_ROOT')) {
        return SITE_ROOT . '/data';
    }

    return dirname(__DIR__) . '/data';
}

function uploads_dir(): string
{
    if (defined('SITE_ROOT')) {
        return SITE_ROOT . '/assets/uploads';
    }

    return dirname(__DIR__) . '/assets/uploads';
}

function storage_path(string $name): string
{
    return storage_dir() . '/' . $name . '.json';
}

function load_json(string $name, array $default = []): array
{
    require_once __DIR__ . '/database.php';

    if (db_enabled()) {
        require_once __DIR__ . '/db_storage.php';

        if (!db()) {
            storage_set_error('Veritabanı bağlantısı kurulamadı.');

            return $default;
        }

        $data = db_load($name);

        return $data !== null ? $data : $default;
    }

    $path = storage_path($name);

    if (!is_file($path)) {
        return $default;
    }

    $raw = file_get_contents($path);

    if ($raw === false || trim($raw) === '') {
        return $default;
    }

    $data = json_decode($raw, true);

    return is_array($data) ? $data : $default;
}

function save_json(string $name, array $data): bool
{
    require_once __DIR__ . '/database.php';
    require_once __DIR__ . '/uploads.php';
    require_once __DIR__ . '/db_helpers.php';

    storage_clear_error();

    $oldData = load_json($name, []);

    if (db_enabled()) {
        if (!db()) {
            storage_set_error('Veritabanı bağlantısı kurulamadı.');

            return false;
        }

        require_once __DIR__ . '/db_storage.php';

        if (db_save($name, $data)) {
            cleanup_replaced_uploads($name, $oldData, $data);
            storage_remove_json($name);

            return true;
        }

        storage_set_error(db_last_error() ?: 'Veritabanına kaydedilemedi.');

        return false;
    }

    $dir = storage_dir();

    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return false;
    }

    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    if ($json === false) {
        return false;
    }

    $path = storage_path($name);
    $tmp = $path . '.tmp';

    if (file_put_contents($tmp, $json, LOCK_EX) === false) {
        return false;
    }

    if (!rename($tmp, $path)) {
        return false;
    }

    cleanup_replaced_uploads($name, $oldData, $data);

    return true;
}

function item_is_active(array $item): bool
{
    if (!array_key_exists('active', $item)) {
        return true;
    }

    $active = $item['active'];

    return $active !== false && $active !== 0 && $active !== '0' && $active !== 'false';
}

function filter_active_items(array $items): array
{
    return array_values(array_filter($items, 'item_is_active'));
}

function site_has_content(): bool
{
    require_once __DIR__ . '/database.php';

    if (db_enabled()) {
        if (!db()) {
            return true;
        }

        require_once __DIR__ . '/db_storage.php';
        $posts = db_load('posts');

        return is_array($posts) && $posts !== [];
    }

    return is_file(storage_path('posts'));
}

function slugify(string $text): string
{
    $text = str_replace(['İ', 'I'], ['i', 'i'], $text);
    $text = mb_strtolower($text, 'UTF-8');
    $map = [
        'ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u',
    ];
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    $text = trim($text, '-');

    return $text !== '' ? $text : 'icerik';
}

function storage_last_error(): ?string
{
    return isset($GLOBALS['storage_last_error']) ? (string) $GLOBALS['storage_last_error'] : db_last_error();
}

function storage_set_error(string $message): void
{
    $GLOBALS['storage_last_error'] = $message;
}

function storage_clear_error(): void
{
    unset($GLOBALS['storage_last_error']);
    db_clear_last_error();
}

function storage_remove_json(string $name): void
{
    $path = storage_path($name);

    if (is_file($path)) {
        @unlink($path);
    }
}

function assign_unique_slug(array &$item, array &$usedSlugs): void
{
    $title = trim((string) ($item['title'] ?? ''));
    $slug = trim((string) ($item['slug'] ?? ''));

    if ($slug === '') {
        $slug = slugify($title);
    }

    $base = $slug;
    $counter = 2;

    while (isset($usedSlugs[$slug])) {
        $slug = $base . '-' . $counter;
        $counter++;
    }

    $usedSlugs[$slug] = true;
    $item['slug'] = $slug;
}

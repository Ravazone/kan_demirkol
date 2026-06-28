<?php

/**
 * JSON dosyalarındaki güncel içeriği veritabanına aktarır.
 * Kullanım: /tools/sync-json-to-db.php?key=kandemirkol-sync
 * İşlem bitince bu dosyayı silin.
 */
require_once dirname(__DIR__) . '/includes/database.php';
require_once dirname(__DIR__) . '/includes/storage.php';
require_once dirname(__DIR__) . '/includes/db_storage.php';

header('Content-Type: application/json; charset=utf-8');

$syncKey = (string) ($_GET['key'] ?? '');

if ($syncKey !== 'kandemirkol-sync') {
    require_once dirname(__DIR__) . '/admin/includes/auth.php';

    if (!admin_is_logged_in()) {
        http_response_code(401);
        echo json_encode(['ok' => false, 'error' => 'Yetkisiz.']);
        exit;
    }
}

if (!db_enabled() || !db()) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Veritabanı bağlantısı yok.']);
    exit;
}

$sections = [
    'hero' => false,
    'posts' => false,
    'works' => true,
    'notebook' => false,
    'films' => false,
    'books' => false,
    'home' => false,
    'about' => false,
    'contact' => false,
    'footer' => false,
];

$results = [];

foreach ($sections as $name => $fixSlugs) {
    $path = storage_path($name);

    if (!is_file($path)) {
        $results[$name] = ['ok' => true, 'skipped' => 'json yok'];
        continue;
    }

    $data = json_decode(file_get_contents($path) ?: '[]', true);

    if (!is_array($data)) {
        $results[$name] = ['ok' => false, 'error' => 'json okunamadi'];
        continue;
    }

    if ($fixSlugs) {
        $usedSlugs = [];

        foreach ($data as &$item) {
            if (!is_array($item)) {
                continue;
            }

            if (!empty($item['title'])) {
                $item['slug'] = slugify((string) $item['title']);
            }

            assign_unique_slug($item, $usedSlugs);
        }
        unset($item);
    }

    if (!save_json($name, $data)) {
        $results[$name] = ['ok' => false, 'error' => storage_last_error() ?: 'kayit basarisiz'];
        continue;
    }

    $results[$name] = [
        'ok' => true,
        'count' => count($data),
    ];
}

echo json_encode(['ok' => true, 'results' => $results], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');

if (!admin_is_logged_in()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Oturum gerekli.']);
    exit;
}

$section = trim($_POST['section'] ?? '');
$payload = $_POST['payload'] ?? '';

if ($section === '' || !preg_match('/^[a-z]+$/', $section)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Geçersiz bölüm.']);
    exit;
}

$data = json_decode($payload, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Geçersiz veri.']);
    exit;
}

function admin_save_fail(string $fallback = 'Kayıt başarısız.'): void
{
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => storage_last_error() ?: $fallback,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($section === 'home') {
    if (!admin_verify_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Geçersiz oturum.']);
        exit;
    }

    unset($data['hero_slides'], $data['hero_title'], $data['hero_subtitle']);

    if (!save_json('home', $data)) {
        admin_save_fail();
    }

    echo json_encode(['ok' => true, 'message' => 'Kaydedildi.']);
    exit;
}

if ($section === 'hero') {
    if (!admin_verify_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Geçersiz oturum.']);
        exit;
    }

    $validPostSlugs = [];

    foreach (load_json('posts', []) as $post) {
        if (!is_array($post)) {
            continue;
        }

        $slug = trim((string) ($post['slug'] ?? ''));

        if ($slug !== '') {
            $validPostSlugs[$slug] = true;
        }
    }

    foreach ($data as &$slide) {
        if (!is_array($slide)) {
            continue;
        }

        $slide['title'] = trim((string) ($slide['title'] ?? ''));
        $slide['subtitle'] = trim((string) ($slide['subtitle'] ?? ''));
        $slide['image'] = trim((string) ($slide['image'] ?? ''));
        $postSlug = trim((string) ($slide['post_slug'] ?? ''));
        $slide['post_slug'] = isset($validPostSlugs[$postSlug]) ? $postSlug : '';
        $slide['active'] = item_is_active($slide);
        unset($slide['alt']);
    }
    unset($slide);

    if (!save_json('hero', $data)) {
        admin_save_fail();
    }

    echo json_encode(['ok' => true, 'message' => 'Kaydedildi.']);
    exit;
}

if ($section === 'recommendations') {
    if (!admin_verify_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Geçersiz oturum.']);
        exit;
    }

    $films = is_array($data['films'] ?? null) ? $data['films'] : [];
    $books = is_array($data['books'] ?? null) ? $data['books'] : [];
    $usedSlugs = [];

    foreach ($films as &$film) {
        if (!is_array($film)) {
            continue;
        }

        assign_unique_slug($film, $usedSlugs);
        $film['active'] = item_is_active($film);
    }
    unset($film);

    $usedSlugs = [];

    foreach ($books as &$book) {
        if (!is_array($book)) {
            continue;
        }

        assign_unique_slug($book, $usedSlugs);
        $book['pages'] = (int) ($book['pages'] ?? 0);
        $book['active'] = item_is_active($book);
    }
    unset($book);

    $okFilms = save_json('films', $films);
    $okBooks = save_json('books', $books);

    if (!$okFilms || !$okBooks) {
        admin_save_fail();
    }

    echo json_encode(['ok' => true, 'message' => 'Kaydedildi.']);
    exit;
}

if ($section === 'contact') {
    if (!admin_verify_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Geçersiz oturum.']);
        exit;
    }

    $footer = [
        'quote' => $data['footer_quote'] ?? '',
        'quote_sig' => $data['footer_quote_sig'] ?? '',
        'newsletter_title' => $data['newsletter_title'] ?? '',
    ];

    unset($data['footer_quote'], $data['footer_quote_sig'], $data['newsletter_title']);

    $okContact = save_json('contact', $data);
    $okFooter = save_json('footer', $footer);

    if (!$okContact || !$okFooter) {
        admin_save_fail();
    }

    echo json_encode(['ok' => true, 'message' => 'Kaydedildi.']);
    exit;
}

if ($section === 'posts') {
    if (!admin_verify_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Geçersiz oturum.']);
        exit;
    }

    $usedSlugs = [];

    foreach ($data as &$post) {
        if (!is_array($post)) {
            continue;
        }

        assign_unique_slug($post, $usedSlugs);
        $post['active'] = item_is_active($post);
        unset($post['image_alt']);
    }
    unset($post);

    if (!save_json('posts', $data)) {
        admin_save_fail();
    }

    echo json_encode(['ok' => true, 'message' => 'Kaydedildi.']);
    exit;
}

if ($section === 'works') {
    if (!admin_verify_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Geçersiz oturum.']);
        exit;
    }

    $usedSlugs = [];

    foreach ($data as &$work) {
        if (!is_array($work)) {
            continue;
        }

        assign_unique_slug($work, $usedSlugs);
        $work['isbn'] = trim((string) ($work['isbn'] ?? ''));
        $work['pages'] = (int) ($work['pages'] ?? 0);
        $work['active'] = item_is_active($work);
    }
    unset($work);

    if (!save_json('works', $data)) {
        admin_save_fail();
    }

    echo json_encode(['ok' => true, 'message' => 'Kaydedildi.']);
    exit;
}

if ($section === 'notebook') {
    if (!admin_verify_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Geçersiz oturum.']);
        exit;
    }

    foreach ($data as &$entry) {
        if (!is_array($entry)) {
            continue;
        }

        $entry['date'] = trim((string) ($entry['date'] ?? ''));
        $entry['image'] = trim((string) ($entry['image'] ?? ''));
        $entry['active'] = item_is_active($entry);
    }
    unset($entry);

    if (!save_json('notebook', $data)) {
        admin_save_fail();
    }

    echo json_encode(['ok' => true, 'message' => 'Kaydedildi.']);
    exit;
}

if ($section === 'events') {
    if (!admin_verify_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Geçersiz oturum.']);
        exit;
    }

    $past = is_array($data['past'] ?? null) ? $data['past'] : [];
    $upcoming = is_array($data['upcoming'] ?? null) ? $data['upcoming'] : [];
    $usedSlugs = [];

    foreach ($past as &$event) {
        if (!is_array($event)) {
            continue;
        }

        assign_unique_slug($event, $usedSlugs);
        $event['date'] = trim((string) ($event['date'] ?? ''));
        $event['location'] = trim((string) ($event['location'] ?? ''));
        $event['note'] = trim((string) ($event['note'] ?? ''));
        $event['image'] = trim((string) ($event['image'] ?? ''));
        $event['media'] = is_array($event['media'] ?? null) ? $event['media'] : [];
        $event['content'] = is_array($event['content'] ?? null) ? $event['content'] : [];
        $event['active'] = item_is_active($event);
        $event['entry_type'] = in_array($event['entry_type'] ?? '', ['event', 'announcement'], true)
            ? $event['entry_type']
            : 'event';
    }
    unset($event);

    $usedSlugs = [];

    foreach ($upcoming as &$event) {
        if (!is_array($event)) {
            continue;
        }

        assign_unique_slug($event, $usedSlugs);
        $event['date'] = trim((string) ($event['date'] ?? ''));
        $event['location'] = trim((string) ($event['location'] ?? ''));
        $event['note'] = trim((string) ($event['note'] ?? ''));
        $event['image'] = trim((string) ($event['image'] ?? ''));
        $event['media'] = is_array($event['media'] ?? null) ? $event['media'] : [];
        $event['content'] = is_array($event['content'] ?? null) ? $event['content'] : [];
        $event['active'] = item_is_active($event);
        $event['entry_type'] = in_array($event['entry_type'] ?? '', ['event', 'announcement'], true)
            ? $event['entry_type']
            : 'announcement';
    }
    unset($event);

    $okPast = save_json('events_past', $past);
    $okUpcoming = save_json('events_upcoming', $upcoming);

    if (!$okPast || !$okUpcoming) {
        admin_save_fail();
    }

    echo json_encode(['ok' => true, 'message' => 'Kaydedildi.']);
    exit;
}

admin_handle_json_save($section, $data);

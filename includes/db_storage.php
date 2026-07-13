<?php

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/db_helpers.php';

function db_decode_json(?string $value, $default = [])
{
    if ($value === null || $value === '') {
        return $default;
    }

    $decoded = json_decode($value, true);

    return is_array($decoded) ? $decoded : $default;
}

function db_row_bool($value): bool
{
    return (bool) $value;
}

function db_load(string $name): ?array
{
    $pdo = db();

    if (!$pdo) {
        return null;
    }

    return match ($name) {
        'hero' => db_load_hero($pdo),
        'posts' => db_load_posts($pdo),
        'works' => db_load_works($pdo),
        'notebook' => db_load_notebook($pdo),
        'films' => db_load_films($pdo),
        'books' => db_load_books($pdo),
        'events_past' => db_load_events($pdo, 'past'),
        'events_upcoming' => db_load_events($pdo, 'upcoming'),
        'home', 'about', 'contact', 'footer' => db_load_setting($pdo, $name),
        'analytics' => db_load_analytics($pdo),
        default => null,
    };
}

function db_save(string $name, array $data): bool
{
    $pdo = db();

    if (!$pdo) {
        db_set_last_error('Veritabanı bağlantısı kurulamadı.');

        return false;
    }

    db_clear_last_error();

    $result = match ($name) {
        'hero' => db_save_hero($pdo, $data),
        'posts' => db_save_posts($pdo, $data),
        'works' => db_save_works($pdo, $data),
        'notebook' => db_save_notebook($pdo, $data),
        'films' => db_save_films($pdo, $data),
        'books' => db_save_books($pdo, $data),
        'events_past' => db_save_events($pdo, $data, 'past'),
        'events_upcoming' => db_save_events($pdo, $data, 'upcoming'),
        'home', 'about', 'contact', 'footer' => db_save_setting($pdo, $name, $data),
        'analytics' => db_save_analytics($pdo, $data),
        default => false,
    };

    if (!$result && db_last_error() === null) {
        db_set_last_error('Kayıt işlemi tamamlanamadı.');
    }

    return $result;
}

function db_load_hero(PDO $pdo): array
{
    db_ensure_hero_post_slug_column($pdo);

    $rows = $pdo->query('SELECT title, subtitle, image, post_slug, active FROM hero_slides ORDER BY sort_order ASC, id ASC')->fetchAll();

    return array_map(static function (array $row): array {
        return [
            'title' => $row['title'],
            'subtitle' => $row['subtitle'] ?? '',
            'image' => $row['image'],
            'post_slug' => $row['post_slug'] ?? '',
            'active' => db_row_bool($row['active']),
        ];
    }, $rows);
}

function db_save_hero(PDO $pdo, array $slides): bool
{
    db_ensure_hero_post_slug_column($pdo);

    try {
        $pdo->beginTransaction();
        $pdo->exec('DELETE FROM hero_slides');
        $stmt = $pdo->prepare('INSERT INTO hero_slides (title, subtitle, image, post_slug, active, sort_order) VALUES (?, ?, ?, ?, ?, ?)');

        foreach (array_values($slides) as $i => $slide) {
            if (!is_array($slide)) {
                continue;
            }

            $stmt->execute([
                trim((string) ($slide['title'] ?? '')),
                trim((string) ($slide['subtitle'] ?? '')),
                trim((string) ($slide['image'] ?? '')),
                trim((string) ($slide['post_slug'] ?? '')),
                db_active_flag($slide),
                $i,
            ]);
        }

        $pdo->commit();

        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        db_set_last_error('hero_slides: ' . $e->getMessage());

        return false;
    }
}

function db_ensure_hero_post_slug_column(PDO $pdo): void
{
    static $checked = false;

    if ($checked) {
        return;
    }

    $checked = true;

    try {
        $pdo->query('SELECT post_slug FROM hero_slides LIMIT 1');
    } catch (Throwable) {
        try {
            $pdo->exec("ALTER TABLE hero_slides ADD COLUMN post_slug VARCHAR(191) NOT NULL DEFAULT '' AFTER image");
        } catch (Throwable $e) {
            db_set_last_error('hero_slides migration: ' . $e->getMessage());
        }
    }
}

function db_load_posts(PDO $pdo): array
{
    $rows = $pdo->query('SELECT slug, date, title, excerpt, image, image_alt, content, active FROM posts ORDER BY sort_order ASC, id ASC')->fetchAll();

    return array_map(static function (array $row): array {
        return [
            'slug' => $row['slug'],
            'date' => $row['date'],
            'title' => $row['title'],
            'excerpt' => $row['excerpt'] ?? '',
            'image' => $row['image'],
            'image_alt' => $row['image_alt'] ?? '',
            'content' => db_decode_json($row['content'], []),
            'active' => db_row_bool($row['active']),
        ];
    }, $rows);
}

function db_save_posts(PDO $pdo, array $posts): bool
{
    return db_save_collection($pdo, 'posts', $posts, static function (PDO $pdo, int $i, array $post): void {
        $stmt = $pdo->prepare('INSERT INTO posts (slug, date, title, excerpt, image, image_alt, content, active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $post['slug'],
            $post['date'] ?? '',
            $post['title'] ?? '',
            $post['excerpt'] ?? '',
            $post['image'] ?? '',
            $post['image_alt'] ?? '',
            json_encode($post['content'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            db_active_flag($post),
            $i,
        ]);
    });
}

function db_load_works(PDO $pdo): array
{
    $rows = $pdo->query('SELECT slug, title, genre, year, cover, `desc`, publisher, pages, isbn, quote, content, active FROM works ORDER BY sort_order ASC, id ASC')->fetchAll();

    return array_map(static function (array $row): array {
        return [
            'slug' => $row['slug'],
            'title' => $row['title'],
            'genre' => $row['genre'] ?? '',
            'year' => $row['year'] ?? '',
            'cover' => $row['cover'] ?? '',
            'desc' => $row['desc'] ?? '',
            'publisher' => $row['publisher'] ?? '',
            'pages' => (int) ($row['pages'] ?? 0),
            'isbn' => $row['isbn'] ?? '',
            'quote' => $row['quote'] ?? '',
            'content' => db_decode_json($row['content'], []),
            'active' => db_row_bool($row['active']),
        ];
    }, $rows);
}

function db_save_works(PDO $pdo, array $works): bool
{
    return db_save_collection($pdo, 'works', $works, static function (PDO $pdo, int $i, array $work): void {
        $stmt = $pdo->prepare('INSERT INTO works (slug, title, genre, year, cover, `desc`, publisher, pages, isbn, quote, content, active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $work['slug'],
            $work['title'] ?? '',
            $work['genre'] ?? '',
            $work['year'] ?? '',
            $work['cover'] ?? '',
            $work['desc'] ?? '',
            $work['publisher'] ?? '',
            (int) ($work['pages'] ?? 0),
            $work['isbn'] ?? '',
            $work['quote'] ?? '',
            json_encode($work['content'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            db_active_flag($work),
            $i,
        ]);
    });
}

function db_load_notebook(PDO $pdo): array
{
    db_ensure_notebook_image_column($pdo);

    $rows = $pdo->query('SELECT date, image, active FROM notebook_entries ORDER BY sort_order ASC, id ASC')->fetchAll();

    return array_map(static function (array $row): array {
        return [
            'date' => $row['date'] ?? '',
            'image' => $row['image'] ?? '',
            'active' => db_row_bool($row['active']),
        ];
    }, $rows);
}

function db_save_notebook(PDO $pdo, array $entries): bool
{
    db_ensure_notebook_image_column($pdo);

    return db_save_collection($pdo, 'notebook_entries', $entries, static function (PDO $pdo, int $i, array $entry): void {
        $stmt = $pdo->prepare('INSERT INTO notebook_entries (date, image, active, sort_order) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $entry['date'] ?? '',
            $entry['image'] ?? '',
            db_active_flag($entry),
            $i,
        ]);
    });
}

function db_ensure_notebook_image_column(PDO $pdo): void
{
    static $checked = false;

    if ($checked) {
        return;
    }

    $checked = true;

    try {
        $pdo->query('SELECT image FROM notebook_entries LIMIT 1');
    } catch (Throwable) {
        try {
            $pdo->exec("ALTER TABLE notebook_entries ADD COLUMN image VARCHAR(512) NOT NULL DEFAULT '' AFTER date");
        } catch (Throwable $e) {
            db_set_last_error('notebook_entries migration: ' . $e->getMessage());
        }
    }

    foreach (['name', 'text'] as $legacyColumn) {
        try {
            $pdo->query('SELECT ' . $legacyColumn . ' FROM notebook_entries LIMIT 1');
            $pdo->exec('ALTER TABLE notebook_entries DROP COLUMN `' . $legacyColumn . '`');
        } catch (Throwable) {
            // Column already removed or unavailable.
        }
    }
}

function db_load_films(PDO $pdo): array
{
    $rows = $pdo->query('SELECT slug, title, director, year, country, duration, image, note, quote, content, active FROM films ORDER BY sort_order ASC, id ASC')->fetchAll();

    return array_map(static function (array $row): array {
        return [
            'slug' => $row['slug'],
            'title' => $row['title'],
            'director' => $row['director'] ?? '',
            'year' => $row['year'] ?? '',
            'country' => $row['country'] ?? '',
            'duration' => $row['duration'] ?? '',
            'image' => $row['image'] ?? '',
            'note' => $row['note'] ?? '',
            'quote' => $row['quote'] ?? '',
            'content' => db_decode_json($row['content'], []),
            'active' => db_row_bool($row['active']),
        ];
    }, $rows);
}

function db_save_films(PDO $pdo, array $films): bool
{
    return db_save_collection($pdo, 'films', $films, static function (PDO $pdo, int $i, array $film): void {
        $stmt = $pdo->prepare('INSERT INTO films (slug, title, director, year, country, duration, image, note, quote, content, active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $film['slug'],
            $film['title'] ?? '',
            $film['director'] ?? '',
            $film['year'] ?? '',
            $film['country'] ?? '',
            $film['duration'] ?? '',
            $film['image'] ?? '',
            $film['note'] ?? '',
            $film['quote'] ?? '',
            json_encode($film['content'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            db_active_flag($film),
            $i,
        ]);
    });
}

function db_load_books(PDO $pdo): array
{
    $rows = $pdo->query('SELECT slug, title, author, year, publisher, pages, image, note, quote, content, active FROM books ORDER BY sort_order ASC, id ASC')->fetchAll();

    return array_map(static function (array $row): array {
        return [
            'slug' => $row['slug'],
            'title' => $row['title'],
            'author' => $row['author'] ?? '',
            'year' => $row['year'] ?? '',
            'publisher' => $row['publisher'] ?? '',
            'pages' => (int) ($row['pages'] ?? 0),
            'image' => $row['image'] ?? '',
            'note' => $row['note'] ?? '',
            'quote' => $row['quote'] ?? '',
            'content' => db_decode_json($row['content'], []),
            'active' => db_row_bool($row['active']),
        ];
    }, $rows);
}

function db_save_books(PDO $pdo, array $books): bool
{
    return db_save_collection($pdo, 'books', $books, static function (PDO $pdo, int $i, array $book): void {
        $stmt = $pdo->prepare('INSERT INTO books (slug, title, author, year, publisher, pages, image, note, quote, content, active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $book['slug'],
            $book['title'] ?? '',
            $book['author'] ?? '',
            $book['year'] ?? '',
            $book['publisher'] ?? '',
            (int) ($book['pages'] ?? 0),
            $book['image'] ?? '',
            $book['note'] ?? '',
            $book['quote'] ?? '',
            json_encode($book['content'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            db_active_flag($book),
            $i,
        ]);
    });
}

function db_ensure_events_table(PDO $pdo): void
{
    static $checked = false;

    if ($checked) {
        return;
    }

    $checked = true;

    try {
        $pdo->query('SELECT id FROM events LIMIT 1');
        db_ensure_events_entry_type_column($pdo);
    } catch (Throwable) {
        try {
            $pdo->exec(
                "CREATE TABLE IF NOT EXISTS `events` (
                  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                  `category` VARCHAR(16) NOT NULL DEFAULT 'past',
                  `slug` VARCHAR(191) NOT NULL,
                  `title` VARCHAR(255) NOT NULL,
                  `date` VARCHAR(32) NOT NULL DEFAULT '',
                  `location` VARCHAR(255) NOT NULL DEFAULT '',
                  `image` VARCHAR(512) NOT NULL DEFAULT '',
                  `note` TEXT NULL,
                  `media` JSON NOT NULL,
                  `content` JSON NOT NULL,
                  `active` TINYINT(1) NOT NULL DEFAULT 1,
                  `sort_order` INT NOT NULL DEFAULT 0,
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `slug_category` (`slug`, `category`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            );
        } catch (Throwable $e) {
            db_set_last_error('events migration: ' . $e->getMessage());
        }
    }
}

function db_ensure_events_entry_type_column(PDO $pdo): void
{
    try {
        $pdo->query('SELECT entry_type FROM events LIMIT 1');
    } catch (Throwable) {
        try {
            $pdo->exec("ALTER TABLE events ADD COLUMN entry_type VARCHAR(20) NOT NULL DEFAULT 'event' AFTER note");
        } catch (Throwable) {
            // column may already exist
        }
    }
}

function db_load_events(PDO $pdo, string $category): array
{
    db_ensure_events_table($pdo);

    $stmt = $pdo->prepare('SELECT slug, title, date, location, image, note, entry_type, media, content, active FROM events WHERE category = ? ORDER BY sort_order ASC, id ASC');
    $stmt->execute([$category]);
    $rows = $stmt->fetchAll();

    return array_map(static function (array $row): array {
        return [
            'slug' => $row['slug'],
            'title' => $row['title'],
            'date' => $row['date'] ?? '',
            'location' => $row['location'] ?? '',
            'image' => $row['image'] ?? '',
            'note' => $row['note'] ?? '',
            'entry_type' => ($row['entry_type'] ?? '') === 'announcement' ? 'announcement' : 'event',
            'media' => db_decode_json($row['media'], []),
            'content' => db_decode_json($row['content'], []),
            'active' => db_row_bool($row['active']),
        ];
    }, $rows);
}

function db_save_events(PDO $pdo, array $events, string $category): bool
{
    db_ensure_events_table($pdo);

    try {
        $pdo->beginTransaction();
        $delete = $pdo->prepare('DELETE FROM events WHERE category = ?');
        $delete->execute([$category]);

        $stmt = $pdo->prepare('INSERT INTO events (category, slug, title, date, location, image, note, entry_type, media, content, active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');

        foreach (array_values($events) as $i => $event) {
            if (!is_array($event)) {
                continue;
            }

            $stmt->execute([
                $category,
                $event['slug'],
                $event['title'] ?? '',
                $event['date'] ?? '',
                $event['location'] ?? '',
                $event['image'] ?? '',
                $event['note'] ?? '',
                ($event['entry_type'] ?? '') === 'announcement' ? 'announcement' : 'event',
                json_encode($event['media'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                json_encode($event['content'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                db_active_flag($event),
                $i,
            ]);
        }

        $pdo->commit();

        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        db_set_last_error('events/' . $category . ': ' . $e->getMessage());

        return false;
    }
}

function db_save_collection(PDO $pdo, string $table, array $items, callable $inserter): bool
{
    try {
        $pdo->beginTransaction();
        $pdo->exec('DELETE FROM `' . str_replace('`', '', $table) . '`');

        foreach (array_values($items) as $i => $item) {
            if (!is_array($item)) {
                continue;
            }

            $inserter($pdo, $i, $item);
        }

        $pdo->commit();

        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        db_set_last_error($table . ': ' . $e->getMessage());

        return false;
    }
}

function db_load_setting(PDO $pdo, string $key): array
{
    $stmt = $pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key = ? LIMIT 1');
    $stmt->execute([$key]);
    $row = $stmt->fetch();

    if (!$row) {
        return [];
    }

    return db_decode_json($row['setting_value'], []);
}

function db_save_setting(PDO $pdo, string $key, array $data): bool
{
    try {
        $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');

        return $stmt->execute([
            $key,
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    } catch (Throwable $e) {
        db_set_last_error('site_settings/' . $key . ': ' . $e->getMessage());

        return false;
    }
}

function db_load_analytics(PDO $pdo): array
{
    $rows = $pdo->query('SELECT visit_date, visit_count FROM visit_stats ORDER BY visit_date ASC')->fetchAll();
    $days = [];

    foreach ($rows as $row) {
        $days[$row['visit_date']] = (int) $row['visit_count'];
    }

    return ['days' => $days];
}

function db_save_analytics(PDO $pdo, array $data): bool
{
    try {
        $pdo->beginTransaction();
        $pdo->exec('DELETE FROM visit_stats');
        $stmt = $pdo->prepare('INSERT INTO visit_stats (visit_date, visit_count) VALUES (?, ?)');
        $days = is_array($data['days'] ?? null) ? $data['days'] : [];

        foreach ($days as $date => $count) {
            $stmt->execute([(string) $date, (int) $count]);
        }

        $pdo->commit();

        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        db_set_last_error('visit_stats: ' . $e->getMessage());

        return false;
    }
}

function admin_db_find_user(string $username): ?array
{
    $pdo = db();

    if (!$pdo) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $row = $stmt->fetch();

    return $row ?: null;
}

function admin_db_update_password(int $userId, string $password): bool
{
    $pdo = db();

    if (!$pdo) {
        return false;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?');

    return $stmt->execute([$hash, $userId]);
}

function admin_db_update_username(int $userId, string $username): bool
{
    $pdo = db();

    if (!$pdo) {
        return false;
    }

    $stmt = $pdo->prepare('UPDATE admin_users SET username = ? WHERE id = ?');

    return $stmt->execute([trim($username), $userId]);
}

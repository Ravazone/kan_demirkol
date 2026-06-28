<?php

/**
 * JSON verilerinden kan_demirkol.sql üretir.
 * Çalıştır: c:\xampp\php\php.exe database/generate_sql.php
 */

$root = dirname(__DIR__);
$dataDir = $root . '/data';
$hash = password_hash('kandemirkol', PASSWORD_DEFAULT);

function q(?string $value): string
{
    return "'" . str_replace(["\\", "'"], ["\\\\", "\\'"], (string) $value) . "'";
}

function jsonQ($value): string
{
    return q(json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}

function loadJsonFile(string $path): array
{
    if (!is_file($path)) {
        return [];
    }

    $data = json_decode(file_get_contents($path) ?: '[]', true);

    return is_array($data) ? $data : [];
}

$sql = [];
$sql[] = '-- Kan Demirkol — Tablo kurulum + örnek içerik';
$sql[] = '-- phpMyAdmin: önce veritabanınızı seçin, sonra bu dosyayı içe aktarın';
$sql[] = '--';
$sql[] = '-- Varsayılan admin:';
$sql[] = '--   Kullanıcı adı: admin';
$sql[] = '--   Şifre: kandemirkol';
$sql[] = '--   (İlk girişten sonra Admin → Hesap bölümünden değiştirin)';
$sql[] = '';
$sql[] = 'SET NAMES utf8mb4;';
$sql[] = 'SET FOREIGN_KEY_CHECKS = 0;';
$sql[] = '';
$sql[] = 'DROP TABLE IF EXISTS `visit_stats`;';
$sql[] = 'DROP TABLE IF EXISTS `site_settings`;';
$sql[] = 'DROP TABLE IF EXISTS `books`;';
$sql[] = 'DROP TABLE IF EXISTS `films`;';
$sql[] = 'DROP TABLE IF EXISTS `notebook_entries`;';
$sql[] = 'DROP TABLE IF EXISTS `works`;';
$sql[] = 'DROP TABLE IF EXISTS `posts`;';
$sql[] = 'DROP TABLE IF EXISTS `hero_slides`;';
$sql[] = 'DROP TABLE IF EXISTS `admin_users`;';
$sql[] = '';
$sql[] = <<<'SQL'
CREATE TABLE `admin_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(64) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `hero_slides` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL DEFAULT '',
  `subtitle` TEXT NULL,
  `image` VARCHAR(512) NOT NULL DEFAULT '',
  `post_slug` VARCHAR(191) NOT NULL DEFAULT '',
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(191) NOT NULL,
  `date` VARCHAR(32) NOT NULL DEFAULT '',
  `title` VARCHAR(255) NOT NULL,
  `excerpt` TEXT NULL,
  `image` VARCHAR(512) NOT NULL DEFAULT '',
  `image_alt` VARCHAR(255) NOT NULL DEFAULT '',
  `content` JSON NOT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `works` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(191) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `genre` VARCHAR(128) NOT NULL DEFAULT '',
  `year` VARCHAR(16) NOT NULL DEFAULT '',
  `cover` VARCHAR(512) NOT NULL DEFAULT '',
  `desc` TEXT NULL,
  `publisher` VARCHAR(255) NOT NULL DEFAULT '',
  `pages` INT UNSIGNED NOT NULL DEFAULT 0,
  `isbn` VARCHAR(64) NOT NULL DEFAULT '',
  `quote` TEXT NULL,
  `content` JSON NOT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notebook_entries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL DEFAULT '',
  `date` VARCHAR(32) NOT NULL DEFAULT '',
  `text` TEXT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `films` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(191) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `director` VARCHAR(255) NOT NULL DEFAULT '',
  `year` VARCHAR(16) NOT NULL DEFAULT '',
  `country` VARCHAR(128) NOT NULL DEFAULT '',
  `duration` VARCHAR(64) NOT NULL DEFAULT '',
  `image` VARCHAR(512) NOT NULL DEFAULT '',
  `note` TEXT NULL,
  `quote` TEXT NULL,
  `content` JSON NOT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `books` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(191) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(255) NOT NULL DEFAULT '',
  `year` VARCHAR(16) NOT NULL DEFAULT '',
  `publisher` VARCHAR(255) NOT NULL DEFAULT '',
  `pages` INT UNSIGNED NOT NULL DEFAULT 0,
  `image` VARCHAR(512) NOT NULL DEFAULT '',
  `note` TEXT NULL,
  `quote` TEXT NULL,
  `content` JSON NOT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `site_settings` (
  `setting_key` VARCHAR(64) NOT NULL,
  `setting_value` JSON NOT NULL,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `visit_stats` (
  `visit_date` DATE NOT NULL,
  `visit_count` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`visit_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;
$sql[] = '';
$sql[] = 'SET FOREIGN_KEY_CHECKS = 1;';
$sql[] = '';
$sql[] = "INSERT INTO `admin_users` (`username`, `password_hash`) VALUES ('admin', " . q($hash) . ');';
$sql[] = '';

$hero = loadJsonFile($dataDir . '/hero.json');
$home = loadJsonFile($dataDir . '/home.json');

foreach ($hero as $i => $slide) {
    $title = trim($slide['title'] ?? '');
    if ($title === '' && $i === 0 && !empty($home['hero_title'])) {
        $title = implode(' ', (array) $home['hero_title']);
    }
    if ($title === '') {
        $title = trim($slide['alt'] ?? '');
    }
    $subtitle = trim($slide['subtitle'] ?? '');
    if ($subtitle === '' && $i === 0) {
        $subtitle = trim($home['hero_subtitle'] ?? '');
    }
    $sql[] = 'INSERT INTO `hero_slides` (`title`, `subtitle`, `image`, `post_slug`, `active`, `sort_order`) VALUES ('
        . q($title) . ', ' . q($subtitle) . ', ' . q($slide['image'] ?? '') . ', ' . q($slide['post_slug'] ?? '') . ', 1, ' . $i . ');';
}

foreach (loadJsonFile($dataDir . '/posts.json') as $i => $post) {
    $sql[] = 'INSERT INTO `posts` (`slug`, `date`, `title`, `excerpt`, `image`, `image_alt`, `content`, `active`, `sort_order`) VALUES ('
        . q($post['slug']) . ', ' . q($post['date'] ?? '') . ', ' . q($post['title']) . ', '
        . q($post['excerpt'] ?? '') . ', ' . q($post['image'] ?? '') . ', ' . q($post['image_alt'] ?? '') . ', '
        . jsonQ($post['content'] ?? []) . ', 1, ' . $i . ');';
}

foreach (loadJsonFile($dataDir . '/works.json') as $i => $work) {
    $sql[] = 'INSERT INTO `works` (`slug`, `title`, `genre`, `year`, `cover`, `desc`, `publisher`, `pages`, `isbn`, `quote`, `content`, `active`, `sort_order`) VALUES ('
        . q($work['slug']) . ', ' . q($work['title']) . ', ' . q($work['genre'] ?? '') . ', '
        . q($work['year'] ?? '') . ', ' . q($work['cover'] ?? '') . ', ' . q($work['desc'] ?? '') . ', '
        . q($work['publisher'] ?? '') . ', ' . (int) ($work['pages'] ?? 0) . ', ' . q($work['isbn'] ?? '') . ', '
        . q($work['quote'] ?? '') . ', ' . jsonQ($work['content'] ?? []) . ', 1, ' . $i . ');';
}

foreach (loadJsonFile($dataDir . '/notebook.json') as $i => $entry) {
    $sql[] = 'INSERT INTO `notebook_entries` (`name`, `date`, `text`, `active`, `sort_order`) VALUES ('
        . q($entry['name'] ?? '') . ', ' . q($entry['date'] ?? '') . ', ' . q($entry['text'] ?? '') . ', 1, ' . $i . ');';
}

foreach (loadJsonFile($dataDir . '/films.json') as $i => $film) {
    $sql[] = 'INSERT INTO `films` (`slug`, `title`, `director`, `year`, `country`, `duration`, `image`, `note`, `quote`, `content`, `active`, `sort_order`) VALUES ('
        . q($film['slug']) . ', ' . q($film['title']) . ', ' . q($film['director'] ?? '') . ', '
        . q($film['year'] ?? '') . ', ' . q($film['country'] ?? '') . ', ' . q($film['duration'] ?? '') . ', '
        . q($film['image'] ?? '') . ', ' . q($film['note'] ?? '') . ', ' . q($film['quote'] ?? '') . ', '
        . jsonQ($film['content'] ?? []) . ', 1, ' . $i . ');';
}

foreach (loadJsonFile($dataDir . '/books.json') as $i => $book) {
    $sql[] = 'INSERT INTO `books` (`slug`, `title`, `author`, `year`, `publisher`, `pages`, `image`, `note`, `quote`, `content`, `active`, `sort_order`) VALUES ('
        . q($book['slug']) . ', ' . q($book['title']) . ', ' . q($book['author'] ?? '') . ', '
        . q($book['year'] ?? '') . ', ' . q($book['publisher'] ?? '') . ', ' . (int) ($book['pages'] ?? 0) . ', '
        . q($book['image'] ?? '') . ', ' . q($book['note'] ?? '') . ', ' . q($book['quote'] ?? '') . ', '
        . jsonQ($book['content'] ?? []) . ', 1, ' . $i . ');';
}

foreach (['home', 'about', 'contact', 'footer'] as $key) {
    $value = loadJsonFile($dataDir . '/' . $key . '.json');
    $sql[] = 'INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES (' . q($key) . ', ' . jsonQ($value) . ');';
}

$output = implode("\n", $sql) . "\n";
file_put_contents(__DIR__ . '/kan_demirkol.sql', $output);
echo "Generated database/kan_demirkol.sql (" . strlen($output) . " bytes)\n";
echo "Admin: admin / kandemirkol\n";

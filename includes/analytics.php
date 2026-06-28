<?php

require_once __DIR__ . '/storage.php';

function track_site_visit(): void
{
    if (PHP_SAPI === 'cli') {
        return;
    }

    static $tracked = false;

    if ($tracked) {
        return;
    }

    $tracked = true;

    $uri = $_SERVER['REQUEST_URI'] ?? '';

    if (str_contains($uri, '/admin')) {
        return;
    }

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $today = date('Y-m-d');
    $sessionKey = 'site_visit_' . $today;

    if (!empty($_SESSION[$sessionKey])) {
        return;
    }

    $_SESSION[$sessionKey] = true;
    increment_visit_count($today);
}

function increment_visit_count(string $date): void
{
    $data = load_json('analytics', ['days' => []]);

    if (!isset($data['days']) || !is_array($data['days'])) {
        $data['days'] = [];
    }

    $data['days'][$date] = (int) ($data['days'][$date] ?? 0) + 1;

    $cutoff = date('Y-m-d', strtotime('-90 days'));

    foreach ($data['days'] as $day => $count) {
        if ($day < $cutoff) {
            unset($data['days'][$day]);
        }
    }

    save_json('analytics', $data);
}

function visit_stats(): array
{
    $data = load_json('analytics', ['days' => []]);
    $days = is_array($data['days'] ?? null) ? $data['days'] : [];
    $today = date('Y-m-d');
    $daily = (int) ($days[$today] ?? 0);
    $monthly = 0;

    for ($i = 0; $i < 30; $i++) {
        $date = date('Y-m-d', strtotime('-' . $i . ' days'));
        $monthly += (int) ($days[$date] ?? 0);
    }

    return [
        'daily' => $daily,
        'monthly' => $monthly,
    ];
}

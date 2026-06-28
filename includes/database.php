<?php

require_once __DIR__ . '/env.php';

function db_config(): array
{
    static $config = null;

    if ($config !== null) {
        return $config;
    }

    env_load();

    $config = [
        'host' => env('DB_HOST', 'localhost') ?: 'localhost',
        'name' => env('DB_NAME', '') ?: '',
        'user' => env('DB_USER', '') ?: '',
        'pass' => env('DB_PASS', '') ?: '',
        'charset' => env('DB_CHARSET', 'utf8mb4') ?: 'utf8mb4',
    ];

    if (is_file(dirname(__DIR__) . '/includes/db.local.php')) {
        $local = require dirname(__DIR__) . '/includes/db.local.php';

        if (is_array($local)) {
            foreach ($local as $key => $value) {
                if ($value !== '' && $value !== null) {
                    $config[$key] = $value;
                }
            }
        }
    }

    if (defined('ADMIN_CONFIG') && is_array(ADMIN_CONFIG['db'] ?? null)) {
        foreach (ADMIN_CONFIG['db'] as $key => $value) {
            if ($value !== '' && $value !== null) {
                $config[$key] = $value;
            }
        }
    }

    foreach (['host', 'name', 'user', 'pass', 'charset'] as $key) {
        $envKey = $key === 'name' ? 'DB_NAME' : ($key === 'pass' ? 'DB_PASS' : ($key === 'user' ? 'DB_USER' : ($key === 'charset' ? 'DB_CHARSET' : 'DB_HOST')));
        $envValue = env($envKey);

        if ($envValue !== null && $envValue !== '') {
            $config[$key] = $envValue;
        }
    }

    return $config;
}

function db_enabled(): bool
{
    env_load();

    if (env('USE_DATABASE') !== null) {
        return env_bool('USE_DATABASE');
    }

    if (defined('ADMIN_CONFIG') && !empty(ADMIN_CONFIG['use_database'])) {
        return true;
    }

    $dbName = env('DB_NAME');

    if (is_string($dbName) && trim($dbName) !== '') {
        return true;
    }

    return is_file(dirname(__DIR__) . '/includes/db.local.php');
}

function db(): ?PDO
{
    static $pdo = null;
    static $failed = false;

    if (!db_enabled()) {
        return null;
    }

    if ($failed) {
        return null;
    }

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = db_config();

    if ($config['name'] === '' || $config['user'] === '') {
        $failed = true;

        return null;
    }

    try {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['name'],
            $config['charset']
        );

        $pdo = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException) {
        $failed = true;
        $pdo = null;
    }

    return $pdo;
}

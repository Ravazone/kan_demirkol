<?php

require_once __DIR__ . '/bootstrap.php';

function admin_auth_disabled(): bool
{
    return !empty(admin_config()['auth_disabled']);
}

function admin_is_logged_in(): bool
{
    if (admin_auth_disabled()) {
        return true;
    }

    return !empty($_SESSION['admin_logged_in']);
}

function admin_current_user_id(): ?int
{
    $id = $_SESSION['admin_user_id'] ?? null;

    return is_int($id) ? $id : (is_numeric($id) ? (int) $id : null);
}

function admin_current_username(): string
{
    return (string) ($_SESSION['admin_user'] ?? 'admin');
}

function admin_require_login(): void
{
    if (admin_auth_disabled()) {
        return;
    }

    if (!admin_is_logged_in()) {
        header('Location: ' . admin_route('login'));
        exit;
    }
}

function admin_attempt_login(string $user, string $pass): bool
{
    require_once SITE_ROOT . '/includes/database.php';

    if (db_enabled() && db()) {
        require_once SITE_ROOT . '/includes/db_storage.php';
        $row = admin_db_find_user($user);

        if ($row && password_verify($pass, $row['password_hash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = $row['username'];
            $_SESSION['admin_user_id'] = (int) $row['id'];

            return true;
        }

        return false;
    }

    $config = admin_config();
    $legacyUser = (string) ($config['admin_user'] ?? 'admin');
    $legacyPass = (string) ($config['admin_password'] ?? '');

    if ($user !== $legacyUser || !hash_equals($legacyPass, $pass)) {
        return false;
    }

    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_user'] = $user;
    $_SESSION['admin_user_id'] = null;

    return true;
}

function admin_logout(): void
{
    unset($_SESSION['admin_logged_in'], $_SESSION['admin_user'], $_SESSION['admin_user_id']);
}

function admin_change_password(string $currentPassword, string $newPassword): bool|string
{
    require_once SITE_ROOT . '/includes/database.php';

    if (!db_enabled() || !db()) {
        return 'Veritabanı bağlantısı yok. .env dosyasını kontrol edin ve database/kan_demirkol.sql içe aktarıldığından emin olun.';
    }

    require_once SITE_ROOT . '/includes/db_storage.php';

    $userId = admin_current_user_id();
    $username = admin_current_username();

    if ($userId === null) {
        return 'Oturum geçersiz. Tekrar giriş yapın.';
    }

    $row = admin_db_find_user($username);

    if (!$row || !password_verify($currentPassword, $row['password_hash'])) {
        return 'Mevcut şifre hatalı.';
    }

    if (strlen($newPassword) < 8) {
        return 'Yeni şifre en az 8 karakter olmalı.';
    }

    if (!admin_db_update_password($userId, $newPassword)) {
        return 'Şifre güncellenemedi.';
    }

    return true;
}

function admin_handle_json_save(string $section, array $data): void
{
    if (!admin_verify_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Geçersiz oturum.']);
        exit;
    }

    if (!save_json($section, $data)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => storage_last_error() ?: 'Kayıt başarısız.']);
        exit;
    }

    echo json_encode(['ok' => true, 'message' => 'Kaydedildi.']);
}

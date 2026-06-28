<?php

require_once __DIR__ . '/includes/layout.php';

admin_require_login();

$success = '';
$error = '';
$dbReady = false;

require_once SITE_ROOT . '/includes/database.php';
$dbReady = db_enabled() && db() instanceof PDO;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['csrf'] ?? null)) {
        $error = 'Geçersiz oturum. Sayfayı yenileyip tekrar deneyin.';
    } else {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($new !== $confirm) {
            $error = 'Yeni şifreler eşleşmiyor.';
        } else {
            $result = admin_change_password($current, $new);

            if ($result === true) {
                $success = 'Şifreniz güncellendi.';
            } else {
                $error = is_string($result) ? $result : 'Şifre güncellenemedi.';
            }
        }
    }
}

admin_render_header('Hesap', 'account');
?>

<section class="admin-card" style="max-width:520px;">
    <h2 class="card-title">Şifre değiştir</h2>

    <?php if (!$dbReady): ?>
    <div class="alert alert-error">
        Veritabanı henüz bağlı değil. Kök dizinde <code>.env</code> dosyasını kontrol edin ve
        <code>database/kan_demirkol.sql</code> dosyasını phpMyAdmin’den içe aktardığınızdan emin olun.
    </div>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" class="admin-form">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(admin_csrf_token()); ?>">

        <label class="admin-field">
            <span class="admin-label">Kullanıcı adı</span>
            <input class="admin-input" type="text" value="<?php echo htmlspecialchars(admin_current_username()); ?>" disabled>
        </label>

        <label class="admin-field">
            <span class="admin-label">Mevcut şifre</span>
            <input class="admin-input" type="password" name="current_password" required autocomplete="current-password" <?php echo $dbReady ? '' : 'disabled'; ?>>
        </label>

        <label class="admin-field">
            <span class="admin-label">Yeni şifre</span>
            <input class="admin-input" type="password" name="new_password" required autocomplete="new-password" minlength="8" <?php echo $dbReady ? '' : 'disabled'; ?>>
        </label>

        <label class="admin-field">
            <span class="admin-label">Yeni şifre (tekrar)</span>
            <input class="admin-input" type="password" name="confirm_password" required autocomplete="new-password" minlength="8" <?php echo $dbReady ? '' : 'disabled'; ?>>
        </label>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary" <?php echo $dbReady ? '' : 'disabled'; ?>>Şifreyi Güncelle</button>
        </div>
    </form>

    <p class="card-text" style="margin-top:1rem;">Varsayılan giriş: <strong>admin</strong> / <strong>kandemirkol</strong> — ilk girişten sonra mutlaka değiştirin.</p>
</section>

<?php admin_render_footer(); ?>

<?php

require_once __DIR__ . '/includes/auth.php';

if (admin_auth_disabled() || admin_is_logged_in()) {
    header('Location: ' . admin_route('index'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (admin_attempt_login($user, $pass)) {
        header('Location: ' . admin_route('index'));
        exit;
    }

    $error = 'Kullanıcı adı veya şifre hatalı.';
}

?><!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş — Kan Demirkol Admin</title>
    <link rel="icon" href="<?php echo htmlspecialchars(site_public_url('favicon.ico')); ?>?v=2" sizes="any">
    <link rel="shortcut icon" href="<?php echo htmlspecialchars(site_public_url('favicon.ico')); ?>?v=2">
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500&family=Special+Elite&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo admin_asset('css/admin.css'); ?>?v=16">
</head>
<body class="login-body">
    <div class="login-card">
        <div class="login-brand">
            <img class="login-mark" src="<?php echo htmlspecialchars(site_public_url('assets/images/kd-logo.png')); ?>?v=2" alt="" width="64" height="64">
            <h1>Kan Demirkol</h1>
            <p class="login-tagline">Yönetim paneline giriş</p>
        </div>
        <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="post" class="login-form">
            <label class="admin-field">
                <span class="admin-label">Kullanıcı adı</span>
                <input class="admin-input" type="text" name="username" required autocomplete="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
            </label>
            <label class="admin-field">
                <span class="admin-label">Şifre</span>
                <span class="password-input-wrap">
                    <input class="admin-input" type="password" name="password" id="loginPassword" required autocomplete="current-password">
                    <button type="button" class="password-toggle" id="passwordToggle" aria-label="Şifreyi göster" aria-pressed="false">
                        <svg class="password-toggle-icon password-toggle-icon--show" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="password-toggle-icon password-toggle-icon--hide" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-10-8-10-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 10 8 10 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <path d="M1 1l22 22"/>
                            <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
                        </svg>
                    </button>
                </span>
            </label>
            <button type="submit" class="btn btn-primary btn-block">GİRİŞ YAP</button>
        </form>
    </div>
    <script>
        (function () {
            var input = document.getElementById('loginPassword');
            var toggle = document.getElementById('passwordToggle');

            if (!input || !toggle) {
                return;
            }

            toggle.addEventListener('click', function () {
                var visible = input.type === 'text';

                input.type = visible ? 'password' : 'text';
                toggle.setAttribute('aria-pressed', visible ? 'false' : 'true');
                toggle.setAttribute('aria-label', visible ? 'Şifreyi göster' : 'Şifreyi gizle');
            });
        })();
    </script>
</body>
</html>

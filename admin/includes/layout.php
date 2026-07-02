<?php

require_once __DIR__ . '/auth.php';

function admin_nav_items(): array
{
    return [
        'index' => ['label' => 'Ana Sayfa', 'icon' => '◈', 'route' => 'index'],
        'home' => ['label' => 'Slider', 'icon' => '⌂', 'route' => 'home'],
        'about' => ['label' => 'Hakkımda', 'icon' => '✎', 'route' => 'about'],
        'posts' => ['label' => 'Yazılar', 'icon' => '¶', 'route' => 'posts'],
        'works' => ['label' => 'Yayınlar', 'icon' => '▣', 'route' => 'works'],
        'events' => ['label' => 'Etkinlikler', 'icon' => '◷', 'route' => 'events'],
        'notebook' => ['label' => 'Defterimden', 'icon' => '☰', 'route' => 'notebook'],
        'recommendations' => ['label' => 'Öneriler', 'icon' => '★', 'route' => 'recommendations'],
        'contact' => ['label' => 'İletişim', 'icon' => '✉', 'route' => 'contact'],
    ];
}

function admin_render_header(string $title, string $active = ''): void
{
    $nav = admin_nav_items();
    ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?> — Kan Demirkol Admin</title>
    <link rel="icon" href="<?php echo htmlspecialchars(site_public_url('favicon.ico')); ?>?v=2" sizes="any">
    <link rel="shortcut icon" href="<?php echo htmlspecialchars(site_public_url('favicon.ico')); ?>?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500;600&family=Libre+Baskerville:ital@0;1&family=Special+Elite&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo admin_asset('css/admin.css'); ?>?v=13">
</head>
<body class="admin-body">
<div class="admin-app">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <img class="sidebar-brand-mark" src="<?php echo htmlspecialchars(site_public_url('assets/images/kd-logo.png')); ?>?v=2" alt="" width="42" height="42">
            <div class="sidebar-brand-text">
                <strong>Kan Demirkol</strong>
                <span>Yönetim Paneli</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <?php foreach ($nav as $key => $item): ?>
            <a href="<?php echo admin_route($item['route']); ?>" class="sidebar-link<?php echo $active === $key ? ' is-active' : ''; ?>">
                <span class="sidebar-icon" aria-hidden="true"><?php echo $item['icon']; ?></span>
                <span><?php echo htmlspecialchars($item['label']); ?></span>
            </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <a href="<?php echo admin_route('account'); ?>" class="sidebar-link sidebar-link--muted">
                <span class="sidebar-icon" aria-hidden="true">⚿</span>
                <span>Hesap</span>
            </a>
            <a href="<?php echo htmlspecialchars(site_public_url()); ?>" class="sidebar-link sidebar-link--muted" target="_blank" rel="noopener">
                <span class="sidebar-icon" aria-hidden="true">↗</span>
                <span>Siteyi Görüntüle</span>
            </a>
            <a href="<?php echo admin_route('logout'); ?>" class="sidebar-link sidebar-link--muted">
                <span class="sidebar-icon" aria-hidden="true">⎋</span>
                <span>Çıkış</span>
            </a>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Menü">☰</button>
                <div>
                    <p class="topbar-eyebrow">Kan Demirkol</p>
                    <h1 class="topbar-title"><?php echo htmlspecialchars($title); ?></h1>
                </div>
            </div>
            <div class="topbar-right">
                <span class="topbar-user"><?php echo htmlspecialchars(admin_current_username()); ?></span>
            </div>
        </header>
        <main class="admin-content">
    <?php
}

function admin_render_footer(): void
{
    ?>
        </main>
    </div>
</div>
<div class="admin-toast" id="adminToast" role="status" aria-live="polite"></div>
<script>
    window.ADMIN = {
        csrf: <?php echo json_encode(admin_csrf_token(), JSON_UNESCAPED_UNICODE); ?>,
        uploadUrl: <?php echo json_encode(admin_route('api.upload'), JSON_UNESCAPED_UNICODE); ?>,
        saveUrl: <?php echo json_encode(admin_route('api.save'), JSON_UNESCAPED_UNICODE); ?>
    };
</script>
<script src="<?php echo admin_asset('js/admin.js'); ?>?v=17"></script>
</body>
</html>
    <?php
}

function admin_field(string $label, string $name, string $value = '', string $type = 'text', array $attrs = []): void
{
    $attrStr = '';
    $extraClass = '';

    foreach ($attrs as $key => $val) {
        if ($key === 'class') {
            $extraClass = ' ' . (string) $val;
            continue;
        }
        $attrStr .= ' ' . htmlspecialchars($key) . '="' . htmlspecialchars((string) $val) . '"';
    }
    ?>
    <label class="admin-field">
        <span class="admin-label"><?php echo htmlspecialchars($label); ?></span>
        <?php if ($type === 'textarea'): ?>
        <textarea class="admin-input admin-textarea<?php echo $extraClass; ?>" name="<?php echo htmlspecialchars($name); ?>"<?php echo $attrStr; ?>><?php echo htmlspecialchars($value); ?></textarea>
        <?php else: ?>
        <input class="admin-input<?php echo $extraClass; ?>" type="<?php echo htmlspecialchars($type); ?>" name="<?php echo htmlspecialchars($name); ?>" value="<?php echo htmlspecialchars($value); ?>"<?php echo $attrStr; ?>>
        <?php endif; ?>
    </label>
    <?php
}

function admin_image_dropzone(string $name, string $value = '', string $label = 'Görsel', string $folder = 'genel'): void
{
    require_once SITE_ROOT . '/includes/uploads.php';

    $preview = $value !== '' ? site_public_url($value) : '';
    ?>
    <div class="admin-field">
        <span class="admin-label"><?php echo htmlspecialchars($label); ?></span>
        <div class="dropzone" data-dropzone data-target="<?php echo htmlspecialchars($name); ?>" data-upload-folder="<?php echo htmlspecialchars(sanitize_upload_folder($folder)); ?>">
            <input type="hidden" name="<?php echo htmlspecialchars($name); ?>" value="<?php echo htmlspecialchars($value); ?>">
            <div class="dropzone-inner">
                <?php if ($preview !== ''): ?>
                <img src="<?php echo htmlspecialchars($preview); ?>" alt="" class="dropzone-preview">
                <?php endif; ?>
                <div class="dropzone-placeholder<?php echo $preview !== '' ? ' is-hidden' : ''; ?>">
                    <span class="dropzone-icon">⬆</span>
                    <p>Görseli sürükleyip bırakın</p>
                    <p class="dropzone-hint">veya tıklayarak seçin · JPG, PNG, WEBP</p>
                </div>
            </div>
        </div>
    </div>
    <?php
}

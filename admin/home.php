<?php

require_once __DIR__ . '/includes/layout.php';

admin_require_login();

$home = load_json('home', []);
$hero = load_json('hero', []);
$posts = load_json('posts', []);

admin_render_header('Slider', 'home');
?>

<section class="admin-card" data-slider-page>
    <div class="repeater-item-header">
        <h2 class="card-title" style="margin:0;border:0;padding:0;">Slider görselleri</h2>
        <button type="button" class="btn btn-primary btn-sm" data-slider-add>+ Slide Ekle</button>
    </div>

    <div class="posts-list" data-slider-list>
        <?php if ($hero === []): ?>
        <p class="posts-list-empty">Henüz slide eklenmemiş.</p>
        <?php else: ?>
        <?php foreach ($hero as $i => $slide): ?>
        <?php
            $slideTitle = trim($slide['title'] ?? '');
            if ($slideTitle === '' && $i === 0 && !empty($home['hero_title'])) {
                $slideTitle = implode(' ', (array) $home['hero_title']);
            }
            if ($slideTitle === '') {
                $slideTitle = trim($slide['alt'] ?? '') ?: ('Slide ' . ($i + 1));
            }
            $slideSubtitle = trim($slide['subtitle'] ?? '');
            if ($slideSubtitle === '' && $i === 0) {
                $slideSubtitle = trim($home['hero_subtitle'] ?? '');
            }
        ?>
        <article class="posts-list-item">
            <div class="posts-list-main">
                <strong class="posts-list-title"><?php echo htmlspecialchars($slideTitle); ?></strong>
                <?php if ($slideSubtitle !== ''): ?>
                <p class="posts-list-excerpt"><?php echo htmlspecialchars($slideSubtitle); ?></p>
                <?php endif; ?>
            </div>
            <div class="posts-list-actions">
                <button type="button" class="btn btn-secondary btn-sm" data-slider-edit="<?php echo $i; ?>">Düzenle</button>
                <button type="button" class="btn btn-danger btn-sm" data-slider-delete="<?php echo $i; ?>">Sil</button>
            </div>
        </article>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<div class="admin-modal" data-slider-modal hidden aria-hidden="true">
    <div class="admin-modal-backdrop" data-slider-modal-close></div>
    <div class="admin-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="sliderModalTitle">
        <div class="admin-modal-header">
            <h2 class="admin-modal-title" id="sliderModalTitle" data-slider-modal-title>Slide Ekle</h2>
            <button type="button" class="admin-modal-close" data-slider-modal-close aria-label="Kapat">×</button>
        </div>
        <form class="admin-form" data-slider-form>
            <div class="form-grid">
                <label class="admin-field">
                    <span class="admin-label">Başlık</span>
                    <input class="admin-input" type="text" name="title" placeholder="Örn: Kelimeler. İz bırakır. Sessizce." required>
                </label>
                <label class="admin-field">
                    <span class="admin-label">İlgili sayfa <span class="admin-label-hint">(isteğe bağlı)</span></span>
                    <select class="admin-input" name="post_slug">
                        <option value="">— Seçilmedi —</option>
                        <?php foreach ($posts as $post): ?>
                        <option value="<?php echo htmlspecialchars($post['slug'] ?? ''); ?>"><?php echo htmlspecialchars($post['title'] ?? ''); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <label class="admin-field">
                <span class="admin-label">Alt metin</span>
                <textarea class="admin-input admin-textarea" name="subtitle" rows="3" placeholder="Hero alanında görünen kısa metin."></textarea>
            </label>
            <div class="admin-field">
                <span class="admin-label">Görsel</span>
                <div class="dropzone" data-dropzone data-target="image" data-upload-folder="slider">
                    <input type="hidden" name="image" value="">
                    <div class="dropzone-inner">
                        <div class="dropzone-placeholder">
                            <span class="dropzone-icon">⬆</span>
                            <p>Görseli sürükleyip bırakın</p>
                            <p class="dropzone-hint">veya tıklayarak seçin · JPG, PNG, WEBP</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-actions admin-modal-actions">
                <button type="button" class="btn btn-ghost" data-slider-modal-close>İptal</button>
                <button type="submit" class="btn btn-primary" data-slider-save>Kaydet</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.ADMIN_HERO = <?php echo json_encode($hero, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    window.ADMIN_HERO_LEGACY = <?php echo json_encode([
        'hero_title' => $home['hero_title'] ?? [],
        'hero_subtitle' => $home['hero_subtitle'] ?? '',
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    window.ADMIN_PUBLIC_BASE = <?php echo json_encode(rtrim(site_public_url(), '/'), JSON_UNESCAPED_UNICODE); ?>;
</script>

<?php admin_render_footer(); ?>

<?php

require_once __DIR__ . '/includes/layout.php';

admin_require_login();

$works = load_json('works', []);

admin_render_header('Eserlerim', 'works');
?>

<section class="admin-card" data-works-page>
    <div class="repeater-item-header">
        <h2 class="card-title" style="margin:0;border:0;padding:0;">Eser listesi</h2>
        <button type="button" class="btn btn-primary btn-sm" data-works-add>+ Eser Ekle</button>
    </div>

    <div class="posts-list" data-works-list>
        <?php if ($works === []): ?>
        <p class="posts-list-empty" data-works-empty>Henüz eser eklenmemiş.</p>
        <?php endif; ?>
    </div>
</section>

<div class="admin-modal" data-works-modal hidden aria-hidden="true">
    <div class="admin-modal-backdrop" data-works-modal-close></div>
    <div class="admin-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="worksModalTitle">
        <div class="admin-modal-header">
            <h2 class="admin-modal-title" id="worksModalTitle" data-works-modal-title>Eser Ekle</h2>
            <button type="button" class="admin-modal-close" data-works-modal-close aria-label="Kapat">×</button>
        </div>
        <form class="admin-form" data-works-form>
            <div class="form-grid">
                <label class="admin-field">
                    <span class="admin-label">Başlık</span>
                    <input class="admin-input" type="text" name="title" placeholder="Örn: Gölgenin Dili" required>
                </label>
                <label class="admin-field">
                    <span class="admin-label">Tür</span>
                    <input class="admin-input" type="text" name="genre" placeholder="Örn: Roman">
                </label>
            </div>
            <label class="admin-field">
                <span class="admin-label">Yıl</span>
                <input class="admin-input" type="text" name="year" placeholder="Örn: 2024">
            </label>
            <div class="admin-field">
                <span class="admin-label">Kapak görseli</span>
                <div class="dropzone" data-dropzone data-target="cover" data-upload-folder="eserlerim">
                    <input type="hidden" name="cover" value="">
                    <div class="dropzone-inner">
                        <div class="dropzone-placeholder">
                            <span class="dropzone-icon">⬆</span>
                            <p>Görseli sürükleyip bırakın</p>
                            <p class="dropzone-hint">veya tıklayarak seçin · JPG, PNG, WEBP</p>
                        </div>
                    </div>
                </div>
            </div>
            <label class="admin-field">
                <span class="admin-label">Kısa açıklama</span>
                <textarea class="admin-input admin-textarea" name="desc" rows="3" placeholder="Liste ve ana sayfada görünen kısa tanım."></textarea>
            </label>
            <div class="form-grid">
                <label class="admin-field">
                    <span class="admin-label">Yayınevi</span>
                    <input class="admin-input" type="text" name="publisher" placeholder="Örn: Kan Demirkol Yayınları">
                </label>
                <label class="admin-field">
                    <span class="admin-label">Sayfa</span>
                    <input class="admin-input" type="number" name="pages" min="0" placeholder="Örn: 248">
                </label>
            </div>
            <label class="admin-field">
                <span class="admin-label">ISBN (isteğe bağlı)</span>
                <input class="admin-input" type="text" name="isbn" placeholder="Örn: 978-975-000-001-1">
            </label>
            <label class="admin-field">
                <span class="admin-label">Alıntı</span>
                <textarea class="admin-input admin-textarea" name="quote" rows="3" placeholder="Kitaptan kısa bir alıntı."></textarea>
            </label>
            <label class="admin-field">
                <span class="admin-label">Detay içerik (her satır bir paragraf)</span>
                <textarea class="admin-input admin-textarea admin-textarea--tall" name="content" rows="8" placeholder="Eser detay sayfasında görünecek metin."></textarea>
            </label>
            <div class="form-actions admin-modal-actions">
                <button type="button" class="btn btn-ghost" data-works-modal-close>İptal</button>
                <button type="submit" class="btn btn-primary" data-works-save>Kaydet</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.ADMIN_WORKS = <?php echo json_encode($works, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    window.ADMIN_PUBLIC_BASE = <?php echo json_encode(rtrim(site_public_url(), '/'), JSON_UNESCAPED_UNICODE); ?>;
</script>

<?php admin_render_footer(); ?>

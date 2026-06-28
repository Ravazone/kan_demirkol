<?php

require_once __DIR__ . '/includes/layout.php';

admin_require_login();

$posts = load_json('posts', []);

admin_render_header('Yazılar', 'posts');
?>

<section class="admin-card" data-posts-page>
    <div class="repeater-item-header">
        <h2 class="card-title" style="margin:0;border:0;padding:0;">Yazı listesi</h2>
        <button type="button" class="btn btn-secondary btn-sm" data-posts-add>+ Yazı Ekle</button>
    </div>

    <div class="posts-list" data-posts-list>
        <?php if ($posts === []): ?>
        <p class="posts-list-empty" data-posts-empty>Henüz yazı eklenmemiş.</p>
        <?php endif; ?>
    </div>
</section>

<div class="admin-modal" data-posts-modal hidden aria-hidden="true">
    <div class="admin-modal-backdrop" data-posts-modal-close></div>
    <div class="admin-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="postsModalTitle">
        <div class="admin-modal-header">
            <h2 class="admin-modal-title" id="postsModalTitle" data-posts-modal-title>Yazı Ekle</h2>
            <button type="button" class="admin-modal-close" data-posts-modal-close aria-label="Kapat">×</button>
        </div>
        <form class="admin-form" data-posts-form>
            <div class="form-grid">
                <label class="admin-field">
                    <span class="admin-label">Başlık</span>
                    <input class="admin-input" type="text" name="title" placeholder="Örn: Gece, Yazı ve Kahve" required>
                </label>
                <label class="admin-field">
                    <span class="admin-label">Tarih</span>
                    <input class="admin-input" type="text" name="date" placeholder="GG.AA.YYYY" required>
                </label>
            </div>
            <label class="admin-field">
                <span class="admin-label">Özet</span>
                <textarea class="admin-input admin-textarea" name="excerpt" rows="3" placeholder="Yazının kısa özeti; liste sayfasında görünür."></textarea>
            </label>
            <div class="admin-field">
                <span class="admin-label">Kapak görseli</span>
                <div class="dropzone" data-dropzone data-target="image" data-upload-folder="yazilar">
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
            <label class="admin-field">
                <span class="admin-label">İçerik (her satır bir paragraf)</span>
                <textarea class="admin-input admin-textarea admin-textarea--tall" name="content" rows="8" placeholder="Her satır yeni bir paragraf olur. Boş satırlar atlanır."></textarea>
            </label>
            <div class="form-actions admin-modal-actions">
                <button type="button" class="btn btn-ghost" data-posts-modal-close>İptal</button>
                <button type="submit" class="btn btn-primary" data-posts-save>Kaydet</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.ADMIN_POSTS = <?php echo json_encode($posts, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    window.ADMIN_PUBLIC_BASE = <?php echo json_encode(rtrim(site_public_url(), '/'), JSON_UNESCAPED_UNICODE); ?>;
</script>

<?php admin_render_footer(); ?>

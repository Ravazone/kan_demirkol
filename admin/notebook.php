<?php

require_once __DIR__ . '/includes/layout.php';

admin_require_login();

$notebook = load_json('notebook', []);

admin_render_header('Defterimden', 'notebook');
?>

<section class="admin-card" data-notebook-page>
    <div class="repeater-item-header">
        <h2 class="card-title" style="margin:0;border:0;padding:0;">Defter notları</h2>
        <button type="button" class="btn btn-primary btn-sm" data-notebook-add>+ Not Ekle</button>
    </div>

    <div class="posts-list" data-notebook-list>
        <?php if ($notebook === []): ?>
        <p class="posts-list-empty" data-notebook-empty>Henüz not eklenmemiş.</p>
        <?php endif; ?>
    </div>
</section>

<div class="admin-modal" data-notebook-modal hidden aria-hidden="true">
    <div class="admin-modal-backdrop" data-notebook-modal-close></div>
    <div class="admin-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="notebookModalTitle">
        <div class="admin-modal-header">
            <h2 class="admin-modal-title" id="notebookModalTitle" data-notebook-modal-title>Not Ekle</h2>
            <button type="button" class="admin-modal-close" data-notebook-modal-close aria-label="Kapat">×</button>
        </div>
        <form class="admin-form" data-notebook-form>
            <div class="form-grid">
                <label class="admin-field">
                    <span class="admin-label">Not adı</span>
                    <input class="admin-input" type="text" name="name" placeholder="Örn: Yağmurlu pencere" required>
                </label>
                <label class="admin-field">
                    <span class="admin-label">Tarih</span>
                    <input class="admin-input" type="text" name="date" placeholder="GG.AA.YYYY" required>
                </label>
            </div>
            <label class="admin-field">
                <span class="admin-label">Metin</span>
                <textarea class="admin-input admin-textarea admin-textarea--tall" name="text" rows="8" placeholder="Defter sayfasında görünecek not metni."></textarea>
            </label>
            <div class="form-actions admin-modal-actions">
                <button type="button" class="btn btn-ghost" data-notebook-modal-close>İptal</button>
                <button type="submit" class="btn btn-primary" data-notebook-save>Kaydet</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.ADMIN_NOTEBOOK = <?php echo json_encode($notebook, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>

<?php admin_render_footer(); ?>

<?php

require_once __DIR__ . '/includes/layout.php';

admin_require_login();

$pastEvents = load_json('events_past', []);
$upcomingEvents = load_json('events_upcoming', []);

admin_render_header('Etkinlikler', 'events');
?>

<section data-events-page data-tab-group>
    <div class="repeater-tabs">
        <button type="button" class="repeater-tab is-active" data-tab="past">Geçmiş Programlar</button>
        <button type="button" class="repeater-tab" data-tab="upcoming">Gelecek Programlar / Duyurular</button>
    </div>

    <div class="tab-panel is-active" data-tab-panel="past">
        <section class="admin-card">
            <div class="repeater-item-header">
                <h2 class="card-title" style="margin:0;border:0;padding:0;">Geçmiş programlar</h2>
                <button type="button" class="btn btn-primary btn-sm" data-past-add>+ Program Ekle</button>
            </div>
            <p class="admin-hint">Her etkinliğe birden fazla fotoğraf ve video ekleyebilirsiniz. Videolar için YouTube veya Vimeo bağlantısı kullanın.</p>
            <div class="posts-list" data-past-list></div>
        </section>
    </div>

    <div class="tab-panel" data-tab-panel="upcoming">
        <section class="admin-card">
            <div class="repeater-item-header">
                <h2 class="card-title" style="margin:0;border:0;padding:0;">Gelecek programlar / duyurular</h2>
                <button type="button" class="btn btn-primary btn-sm" data-upcoming-add>+ Duyuru Ekle</button>
            </div>
            <p class="admin-hint">Öneriler bölümündeki gibi: kapak görseli yükleyin, detay metnini yazın, galeriye fotoğraf ve video ekleyin.</p>
            <div class="posts-list" data-upcoming-list></div>
        </section>
    </div>
</section>

<div class="admin-modal" data-events-modal hidden aria-hidden="true">
    <div class="admin-modal-backdrop" data-events-modal-close></div>
    <div class="admin-modal-dialog admin-modal-dialog--wide" role="dialog" aria-modal="true" aria-labelledby="eventsModalTitle">
        <div class="admin-modal-header">
            <h2 class="admin-modal-title" id="eventsModalTitle" data-events-modal-title>Program Ekle</h2>
            <button type="button" class="admin-modal-close" data-events-modal-close aria-label="Kapat">×</button>
        </div>
        <form class="admin-form" data-events-form>
            <div class="form-grid">
                <label class="admin-field">
                    <span class="admin-label">Başlık</span>
                    <input class="admin-input" type="text" name="title" placeholder="Örn: İstanbul Kitap Fuarı Söyleşisi" required>
                </label>
                <label class="admin-field">
                    <span class="admin-label">Tarih</span>
                    <input class="admin-input" type="text" name="date" placeholder="GG.AA.YYYY">
                </label>
            </div>
            <label class="admin-field">
                <span class="admin-label">Konum</span>
                <input class="admin-input" type="text" name="location" placeholder="Örn: İstanbul · Moda Sahnesi">
            </label>
            <div class="admin-field">
                <span class="admin-label">Kapak görseli</span>
                <div class="dropzone" data-dropzone data-target="image" data-upload-folder="etkinlikler">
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
                <span class="admin-label">Kısa not</span>
                <textarea class="admin-input admin-textarea" name="note" rows="3" placeholder="Liste sayfasında görünen kısa açıklama."></textarea>
            </label>
            <label class="admin-field">
                <span class="admin-label">Detay (her satır bir paragraf)</span>
                <textarea class="admin-input admin-textarea admin-textarea--tall" name="content" rows="6" placeholder="Detay sayfasında görünecek metin."></textarea>
            </label>
            <div class="admin-field">
                <span class="admin-label">Fotoğraf ve videolar</span>
                <div class="media-gallery" data-events-media-list></div>
                <div class="media-gallery-actions">
                    <button type="button" class="btn btn-secondary btn-sm" data-events-add-photo>+ Fotoğraf Ekle</button>
                    <button type="button" class="btn btn-secondary btn-sm" data-events-add-video>+ Video Bağlantısı Ekle</button>
                </div>
                <p class="dropzone-hint">Videolar için YouTube veya Vimeo URL'si girin.</p>
            </div>
            <div class="form-actions admin-modal-actions">
                <button type="button" class="btn btn-ghost" data-events-modal-close>İptal</button>
                <button type="submit" class="btn btn-primary" data-events-save>Kaydet</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.ADMIN_EVENTS_PAST = <?php echo json_encode($pastEvents, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    window.ADMIN_EVENTS_UPCOMING = <?php echo json_encode($upcomingEvents, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    window.ADMIN_PUBLIC_BASE = <?php echo json_encode(rtrim(site_public_url(), '/'), JSON_UNESCAPED_UNICODE); ?>;
</script>

<?php admin_render_footer(); ?>

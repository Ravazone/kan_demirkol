<?php

require_once __DIR__ . '/includes/layout.php';

admin_require_login();

$films = load_json('films', []);
$books = load_json('books', []);

admin_render_header('Öneriler', 'recommendations');
?>

<section data-recommendations-page data-tab-group>
    <div class="repeater-tabs">
        <button type="button" class="repeater-tab is-active" data-tab="films">Filmler</button>
        <button type="button" class="repeater-tab" data-tab="books">Kitaplar</button>
    </div>

    <div class="tab-panel is-active" data-tab-panel="films">
        <section class="admin-card">
            <div class="repeater-item-header">
                <h2 class="card-title" style="margin:0;border:0;padding:0;">Film önerileri</h2>
                <button type="button" class="btn btn-primary btn-sm" data-films-add>+ Film Ekle</button>
            </div>
            <div class="posts-list" data-films-list>
                <?php if ($films === []): ?>
                <p class="posts-list-empty">Henüz film eklenmemiş.</p>
                <?php else: ?>
                <?php foreach ($films as $i => $film): ?>
                <article class="posts-list-item">
                    <div class="posts-list-main">
                        <?php if (!empty($film['director']) || !empty($film['year'])): ?>
                        <span class="posts-list-date"><?php echo htmlspecialchars(trim(($film['director'] ?? '') . (!empty($film['director']) && !empty($film['year']) ? ' · ' : '') . ($film['year'] ?? ''))); ?></span>
                        <?php endif; ?>
                        <strong class="posts-list-title"><?php echo htmlspecialchars($film['title'] ?? 'Başlıksız film'); ?></strong>
                        <?php if (!empty($film['note'])): ?>
                        <p class="posts-list-excerpt"><?php echo htmlspecialchars($film['note']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="posts-list-actions">
                        <button type="button" class="btn btn-secondary btn-sm" data-films-edit="<?php echo $i; ?>">Düzenle</button>
                        <button type="button" class="btn btn-danger btn-sm" data-films-delete="<?php echo $i; ?>">Sil</button>
                    </div>
                </article>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <div class="tab-panel" data-tab-panel="books">
        <section class="admin-card">
            <div class="repeater-item-header">
                <h2 class="card-title" style="margin:0;border:0;padding:0;">Kitap önerileri</h2>
                <button type="button" class="btn btn-primary btn-sm" data-books-add>+ Kitap Ekle</button>
            </div>
            <div class="posts-list" data-books-list>
                <?php if ($books === []): ?>
                <p class="posts-list-empty">Henüz kitap eklenmemiş.</p>
                <?php else: ?>
                <?php foreach ($books as $i => $book): ?>
                <article class="posts-list-item">
                    <div class="posts-list-main">
                        <?php if (!empty($book['author']) || !empty($book['year'])): ?>
                        <span class="posts-list-date"><?php echo htmlspecialchars(trim(($book['author'] ?? '') . (!empty($book['author']) && !empty($book['year']) ? ' · ' : '') . ($book['year'] ?? ''))); ?></span>
                        <?php endif; ?>
                        <strong class="posts-list-title"><?php echo htmlspecialchars($book['title'] ?? 'Başlıksız kitap'); ?></strong>
                        <?php if (!empty($book['note'])): ?>
                        <p class="posts-list-excerpt"><?php echo htmlspecialchars($book['note']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="posts-list-actions">
                        <button type="button" class="btn btn-secondary btn-sm" data-books-edit="<?php echo $i; ?>">Düzenle</button>
                        <button type="button" class="btn btn-danger btn-sm" data-books-delete="<?php echo $i; ?>">Sil</button>
                    </div>
                </article>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </div>
</section>

<div class="admin-modal" data-films-modal hidden aria-hidden="true">
    <div class="admin-modal-backdrop" data-films-modal-close></div>
    <div class="admin-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="filmsModalTitle">
        <div class="admin-modal-header">
            <h2 class="admin-modal-title" id="filmsModalTitle" data-films-modal-title>Film Ekle</h2>
            <button type="button" class="admin-modal-close" data-films-modal-close aria-label="Kapat">×</button>
        </div>
        <form class="admin-form" data-films-form>
            <div class="form-grid">
                <label class="admin-field">
                    <span class="admin-label">Başlık</span>
                    <input class="admin-input" type="text" name="title" placeholder="Örn: Casablanca" required>
                </label>
                <label class="admin-field">
                    <span class="admin-label">Yönetmen</span>
                    <input class="admin-input" type="text" name="director" placeholder="Örn: Michael Curtiz">
                </label>
            </div>
            <div class="form-grid">
                <label class="admin-field">
                    <span class="admin-label">Yıl</span>
                    <input class="admin-input" type="text" name="year" placeholder="Örn: 1942">
                </label>
                <label class="admin-field">
                    <span class="admin-label">Ülke</span>
                    <input class="admin-input" type="text" name="country" placeholder="Örn: ABD">
                </label>
            </div>
            <label class="admin-field">
                <span class="admin-label">Süre</span>
                <input class="admin-input" type="text" name="duration" placeholder="Örn: 102 dk">
            </label>
            <div class="admin-field">
                <span class="admin-label">Poster görseli</span>
                <div class="dropzone" data-dropzone data-target="image" data-upload-folder="filmler">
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
                <textarea class="admin-input admin-textarea" name="note" rows="3" placeholder="Liste sayfasında görünen kısa not."></textarea>
            </label>
            <label class="admin-field">
                <span class="admin-label">Alıntı</span>
                <input class="admin-input" type="text" name="quote" placeholder="Filmden veya hakkında kısa alıntı.">
            </label>
            <label class="admin-field">
                <span class="admin-label">Detay (her satır bir paragraf)</span>
                <textarea class="admin-input admin-textarea admin-textarea--tall" name="content" rows="6" placeholder="Detay sayfasında görünecek metin."></textarea>
            </label>
            <div class="form-actions admin-modal-actions">
                <button type="button" class="btn btn-ghost" data-films-modal-close>İptal</button>
                <button type="submit" class="btn btn-primary" data-films-save>Kaydet</button>
            </div>
        </form>
    </div>
</div>

<div class="admin-modal" data-books-modal hidden aria-hidden="true">
    <div class="admin-modal-backdrop" data-books-modal-close></div>
    <div class="admin-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="booksModalTitle">
        <div class="admin-modal-header">
            <h2 class="admin-modal-title" id="booksModalTitle" data-books-modal-title>Kitap Ekle</h2>
            <button type="button" class="admin-modal-close" data-books-modal-close aria-label="Kapat">×</button>
        </div>
        <form class="admin-form" data-books-form>
            <div class="form-grid">
                <label class="admin-field">
                    <span class="admin-label">Başlık</span>
                    <input class="admin-input" type="text" name="title" placeholder="Örn: Satranç" required>
                </label>
                <label class="admin-field">
                    <span class="admin-label">Yazar</span>
                    <input class="admin-input" type="text" name="author" placeholder="Örn: Stefan Zweig">
                </label>
            </div>
            <div class="form-grid">
                <label class="admin-field">
                    <span class="admin-label">Yıl</span>
                    <input class="admin-input" type="text" name="year" placeholder="Örn: 1942">
                </label>
                <label class="admin-field">
                    <span class="admin-label">Yayınevi</span>
                    <input class="admin-input" type="text" name="publisher" placeholder="Örn: Can Yayınları">
                </label>
            </div>
            <label class="admin-field">
                <span class="admin-label">Sayfa</span>
                <input class="admin-input" type="number" name="pages" min="0" placeholder="Örn: 248">
            </label>
            <div class="admin-field">
                <span class="admin-label">Kapak görseli</span>
                <div class="dropzone" data-dropzone data-target="image" data-upload-folder="kitaplar">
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
                <textarea class="admin-input admin-textarea" name="note" rows="3" placeholder="Liste sayfasında görünen kısa not."></textarea>
            </label>
            <label class="admin-field">
                <span class="admin-label">Alıntı</span>
                <input class="admin-input" type="text" name="quote" placeholder="Kitaptan veya hakkında kısa alıntı.">
            </label>
            <label class="admin-field">
                <span class="admin-label">Detay (her satır bir paragraf)</span>
                <textarea class="admin-input admin-textarea admin-textarea--tall" name="content" rows="6" placeholder="Detay sayfasında görünecek metin."></textarea>
            </label>
            <div class="form-actions admin-modal-actions">
                <button type="button" class="btn btn-ghost" data-books-modal-close>İptal</button>
                <button type="submit" class="btn btn-primary" data-books-save>Kaydet</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.ADMIN_FILMS = <?php echo json_encode($films, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    window.ADMIN_BOOKS = <?php echo json_encode($books, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    window.ADMIN_PUBLIC_BASE = <?php echo json_encode(rtrim(site_public_url(), '/'), JSON_UNESCAPED_UNICODE); ?>;
</script>

<?php admin_render_footer(); ?>

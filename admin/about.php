<?php

require_once __DIR__ . '/includes/layout.php';

admin_require_login();

$about = load_json('about', []);

admin_render_header('Hakkımda', 'about');
?>

<form class="admin-form" data-admin-form data-section="about" data-builder="buildAboutPayload">
    <section class="admin-card">
        <h2 class="card-title">Profil</h2>
        <?php admin_image_dropzone('image', $about['image'] ?? '', 'Profil fotoğrafı', 'hakkimda'); ?>
        <?php admin_field('Fotoğraf alt metni', 'image_alt', $about['image_alt'] ?? ''); ?>
        <?php admin_field('Paragraflar (her satır bir paragraf)', 'paragraphs', implode("\n", $about['paragraphs'] ?? []), 'textarea', ['rows' => 10, 'class' => 'admin-textarea admin-textarea--tall']); ?>
        <?php admin_field('Alıntı', 'quote', $about['quote'] ?? '', 'textarea'); ?>
        <?php admin_field('İmza', 'quote_sig', $about['quote_sig'] ?? '- k.'); ?>
    </section>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Kaydet</button>
    </div>
</form>

<?php admin_render_footer(); ?>

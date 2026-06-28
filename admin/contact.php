<?php

require_once __DIR__ . '/includes/layout.php';

admin_require_login();

$contact = load_json('contact', []);
$footer = load_json('footer', []);

admin_render_header('İletişim', 'contact');
?>

<form class="admin-form" data-admin-form data-section="contact" data-builder="buildContactPayload">
    <section class="admin-card">
        <h2 class="card-title">İletişim sayfası</h2>
        <?php admin_field('Sayfa giriş metni', 'intro', $contact['intro'] ?? '', 'textarea'); ?>
        <?php admin_field('E-posta', 'email', $contact['email'] ?? '', 'email'); ?>
        <?php admin_field('Instagram URL', 'instagram', $contact['instagram'] ?? ''); ?>
        <?php admin_field('Facebook URL', 'facebook', $contact['facebook'] ?? ''); ?>
        <?php admin_field('YouTube URL', 'youtube', $contact['youtube'] ?? ''); ?>
        <?php admin_field('X (Twitter) URL', 'twitter', $contact['twitter'] ?? ''); ?>
    </section>

    <section class="admin-card">
        <h2 class="card-title">Footer</h2>
        <?php admin_field('Alıntı', 'footer_quote', $footer['quote'] ?? '', 'textarea'); ?>
        <?php admin_field('İmza', 'footer_quote_sig', $footer['quote_sig'] ?? '- k.'); ?>
        <?php admin_field('Bülten başlığı', 'newsletter_title', $footer['newsletter_title'] ?? ''); ?>
    </section>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Kaydet</button>
    </div>
</form>

<?php admin_render_footer(); ?>

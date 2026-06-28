<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Hakkımda — Kan Demirkol';
$currentPage = 'about';

include __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="page-inner">
        <header class="page-header">
            <h1 class="page-title">Hakkımda.</h1>
            <div class="page-divider"></div>
        </header>

        <div class="about-page">
            <div class="about-page-photo">
                <img src="<?php echo asset($aboutPage['image'] ?? 'assets/images/man-rain.jpg'); ?>" alt="<?php echo htmlspecialchars($aboutPage['image_alt'] ?? 'Kan Demirkol'); ?>">
            </div>
            <div class="about-page-text">
                <?php foreach ($aboutPage['paragraphs'] ?? [] as $paragraph): ?>
                <p><?php echo htmlspecialchars($paragraph); ?></p>
                <?php endforeach; ?>
                <blockquote class="page-quote">“<?php echo htmlspecialchars(trim($aboutPage['quote'] ?? '')); ?><span class="sig"><?php echo htmlspecialchars($aboutPage['quote_sig'] ?? '- k.'); ?></span></blockquote>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

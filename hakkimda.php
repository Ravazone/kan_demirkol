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
                <?php
                    $aboutParagraphs = array_values(array_filter(
                        array_map(static fn ($paragraph) => trim((string) $paragraph), (array) ($aboutPage['paragraphs'] ?? [])),
                        static fn ($paragraph) => $paragraph !== ''
                    ));
                    $aboutQuote = trim((string) ($aboutPage['quote'] ?? ''));
                    $hasAboutText = $aboutParagraphs !== [] || $aboutQuote !== '';
                ?>
                <?php if ($hasAboutText): ?>
                <?php foreach ($aboutParagraphs as $paragraph): ?>
                <p><?php echo htmlspecialchars($paragraph); ?></p>
                <?php endforeach; ?>
                <?php if ($aboutQuote !== ''): ?>
                <blockquote class="page-quote"><?php echo htmlspecialchars($aboutQuote); ?><span class="sig"><?php echo htmlspecialchars($aboutPage['quote_sig'] ?? '- k.'); ?></span></blockquote>
                <?php endif; ?>
                <?php else: ?>
                <div class="about-empty">
                    <div class="about-empty__frame">
                        <span class="about-empty__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                                <path d="M6 4.5h9.5L18 7v12.5H6V4.5z"></path>
                                <path d="M15.5 4.5V7H18"></path>
                                <line x1="8.5" y1="10.5" x2="15.5" y2="10.5"></line>
                                <line x1="8.5" y1="14" x2="13.5" y2="14"></line>
                            </svg>
                        </span>
                        <p class="about-empty__title">Henüz metin eklenmemiş.</p>
                        <p class="about-empty__text">Hakkımda yazısı burada görünecek.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

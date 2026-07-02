<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/share.php';

$slug = trim($_GET['slug'] ?? '');
$work = $slug !== '' ? getWorkBySlug($slug) : null;

if ($work === null) {
    header('Location: ' . route('works'));
    exit;
}

$pageTitle = $work['title'] . ' — Kan Demirkol';
$currentPage = 'works';

include __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="page-inner">
        <a href="<?php echo route('works'); ?>" class="back-link">← YAYINLARA DÖN</a>

        <?php render_share_buttons($work['title']); ?>

        <article class="work-detail">
            <div class="work-detail-cover">
                <img src="<?php echo media_asset($work['cover'] ?? ''); ?>" alt="<?php echo htmlspecialchars($work['title']); ?>">
            </div>
            <div class="work-detail-info">
                <header class="work-detail-header">
                    <h1 class="work-detail-title"><?php echo htmlspecialchars(turkishUpper($work['title'])); ?></h1>
                    <p class="work-detail-meta">
                        <span><?php echo htmlspecialchars($work['genre']); ?></span>
                        <span class="entry-sep">|</span>
                        <span><?php echo htmlspecialchars($work['year']); ?></span>
                    </p>
                </header>

                <blockquote class="work-detail-quote">“<?php echo htmlspecialchars($work['quote']); ?>”</blockquote>

                <div class="work-detail-specs">
                    <p><strong>Yayınevi:</strong> <?php echo htmlspecialchars($work['publisher']); ?></p>
                    <p><strong>Sayfa:</strong> <?php echo (int) $work['pages']; ?></p>
                    <p><strong>ISBN:</strong> <?php echo htmlspecialchars($work['isbn']); ?></p>
                </div>

                <div class="work-detail-content">
                    <?php foreach ($work['content'] as $paragraph): ?>
                    <p><?php echo htmlspecialchars($paragraph); ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

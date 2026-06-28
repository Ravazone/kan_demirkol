<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Eserlerim — Kan Demirkol';
$currentPage = 'works';

include __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="page-inner">
        <header class="page-header">
            <h1 class="page-title">Eserlerim.</h1>
            <div class="page-divider"></div>
            <p class="page-intro">Raflarda duran değil, içimde yaşayan kitaplar.</p>
        </header>

        <div class="works-list">
            <?php foreach ($allWorks as $work): ?>
            <a href="<?php echo workUrl($work); ?>" class="work-card work-card--link">
                <div class="work-card-cover">
                    <img src="<?php echo media_asset($work['cover'] ?? ''); ?>" alt="<?php echo htmlspecialchars($work['title']); ?>">
                </div>
                <div class="work-card-info">
                    <h2 class="work-card-title"><?php echo htmlspecialchars(turkishUpper($work['title'])); ?></h2>
                    <p class="work-card-meta">
                        <span><?php echo htmlspecialchars($work['genre']); ?></span>
                        <span class="entry-sep">|</span>
                        <span><?php echo htmlspecialchars($work['year']); ?></span>
                    </p>
                    <p class="work-card-desc"><?php echo htmlspecialchars($work['desc']); ?></p>
                    <span class="work-card-more">DETAYLARI GÖR →</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

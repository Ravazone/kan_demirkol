<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Yazılar — Kan Demirkol';
$currentPage = 'posts';

include __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="page-inner">
        <header class="page-header">
            <h1 class="page-title">Yazılar.</h1>
            <div class="page-divider"></div>
            <p class="page-intro">Gece yarısı, sabah erkeni ve aradaki tüm sessiz anlardan notlar.</p>
        </header>

        <ul class="entries-list">
            <?php foreach ($allPosts as $post): ?>
            <li class="entry-item">
                <a href="<?php echo postUrl($post); ?>" class="entry-row entry-row--link">
                    <span class="entry-date"><?php echo htmlspecialchars($post['date']); ?></span>
                    <span class="entry-sep">|</span>
                    <div class="entry-body">
                        <h2 class="entry-title"><?php echo htmlspecialchars($post['title']); ?></h2>
                        <p class="entry-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                        <span class="entry-more">DAHA FAZLA OKU →</span>
                    </div>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

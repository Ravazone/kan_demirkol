<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Öneriler — Kan Demirkol';
$currentPage = 'recommendations';

include __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="page-inner">
        <header class="page-header">
            <h1 class="page-title">Öneriler.</h1>
            <div class="page-divider"></div>
            <p class="page-intro">Gece yarısı izlediğim filmler, sabaha kadar okuduğum kitaplar. Hepsi bir iz bıraktı.</p>
        </header>

        <div class="recommendations-grid">
            <section class="recommendations-col">
                <h2 class="recommendations-heading">FİLM</h2>
                <ul class="recommendations-list">
                    <?php foreach ($filmRecommendations as $film): ?>
                    <li class="recommendation-item">
                        <a href="<?php echo filmUrl($film); ?>" class="recommendation-link">
                            <div class="recommendation-poster">
                                <img src="<?php echo asset($film['image']); ?>" alt="<?php echo htmlspecialchars($film['title']); ?>">
                            </div>
                            <div class="recommendation-body">
                                <h3 class="recommendation-title"><?php echo htmlspecialchars(turkishUpper($film['title'])); ?></h3>
                                <p class="recommendation-meta">
                                    <span class="meta-label">Yönetmen:</span>
                                    <?php echo htmlspecialchars($film['director']); ?>
                                    <span class="entry-sep">|</span>
                                    <?php echo htmlspecialchars($film['year']); ?>
                                </p>
                                <p class="recommendation-note"><?php echo htmlspecialchars($film['note']); ?></p>
                                <span class="recommendation-more">DETAYLARI GÖR →</span>
                            </div>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="recommendations-col">
                <h2 class="recommendations-heading">KİTAP</h2>
                <ul class="recommendations-list">
                    <?php foreach ($bookRecommendations as $book): ?>
                    <li class="recommendation-item">
                        <a href="<?php echo bookUrl($book); ?>" class="recommendation-link">
                            <div class="recommendation-poster">
                                <img src="<?php echo asset($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                            </div>
                            <div class="recommendation-body">
                                <h3 class="recommendation-title"><?php echo htmlspecialchars(turkishUpper($book['title'])); ?></h3>
                                <p class="recommendation-meta">
                                    <span class="meta-label">Yazar:</span>
                                    <?php echo htmlspecialchars($book['author']); ?>
                                    <span class="entry-sep">|</span>
                                    <?php echo htmlspecialchars($book['year']); ?>
                                </p>
                                <p class="recommendation-note"><?php echo htmlspecialchars($book['note']); ?></p>
                                <span class="recommendation-more">DETAYLARI GÖR →</span>
                            </div>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

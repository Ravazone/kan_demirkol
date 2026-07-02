<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Etkinlikler — Kan Demirkol';
$currentPage = 'events';

include __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="page-inner">
        <header class="page-header">
            <h1 class="page-title">Etkinlikler.</h1>
            <div class="page-divider"></div>
            <p class="page-intro">Okuma geceleri, söyleşiler ve yaklaşan duyurular.</p>
        </header>

        <div class="recommendations-grid events-grid">
            <section class="recommendations-col">
                <h2 class="recommendations-heading">GEÇMİŞ PROGRAMLAR</h2>
                <ul class="recommendations-list">
                    <?php if ($pastEvents === []): ?>
                    <li class="recommendation-item recommendation-item--empty">
                        <p class="recommendation-note">Henüz geçmiş program eklenmemiş.</p>
                    </li>
                    <?php else: ?>
                    <?php foreach ($pastEvents as $event): ?>
                    <li class="recommendation-item">
                        <a href="<?php echo eventUrl($event); ?>" class="recommendation-link">
                            <div class="recommendation-poster">
                                <img src="<?php echo media_asset($event['image'] ?? '', 'assets/images/book-cover.jpg'); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
                            </div>
                            <div class="recommendation-body">
                                <h3 class="recommendation-title"><?php echo htmlspecialchars(turkishUpper($event['title'])); ?></h3>
                                <p class="recommendation-meta">
                                    <?php if (!empty($event['date'])): ?>
                                    <span class="meta-label">Tarih:</span>
                                    <?php echo htmlspecialchars($event['date']); ?>
                                    <?php endif; ?>
                                    <?php if (!empty($event['location'])): ?>
                                    <span class="entry-sep">|</span>
                                    <?php echo htmlspecialchars($event['location']); ?>
                                    <?php endif; ?>
                                </p>
                                <?php if (!empty($event['note'])): ?>
                                <p class="recommendation-note"><?php echo htmlspecialchars($event['note']); ?></p>
                                <?php endif; ?>
                                <span class="recommendation-more">DETAYLARI GÖR →</span>
                            </div>
                        </a>
                    </li>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </section>

            <section class="recommendations-col">
                <h2 class="recommendations-heading">GELECEK PROGRAMLAR / DUYURULAR</h2>
                <ul class="recommendations-list">
                    <?php if ($upcomingEvents === []): ?>
                    <li class="recommendation-item recommendation-item--empty">
                        <p class="recommendation-note">Yaklaşan program veya duyuru bulunmuyor.</p>
                    </li>
                    <?php else: ?>
                    <?php foreach ($upcomingEvents as $event): ?>
                    <li class="recommendation-item">
                        <a href="<?php echo eventUrl($event); ?>" class="recommendation-link">
                            <div class="recommendation-poster">
                                <img src="<?php echo media_asset($event['image'] ?? '', 'assets/images/book-cover.jpg'); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
                            </div>
                            <div class="recommendation-body">
                                <h3 class="recommendation-title"><?php echo htmlspecialchars(turkishUpper($event['title'])); ?></h3>
                                <p class="recommendation-meta">
                                    <?php if (!empty($event['date'])): ?>
                                    <span class="meta-label">Tarih:</span>
                                    <?php echo htmlspecialchars($event['date']); ?>
                                    <?php endif; ?>
                                    <?php if (!empty($event['location'])): ?>
                                    <span class="entry-sep">|</span>
                                    <?php echo htmlspecialchars($event['location']); ?>
                                    <?php endif; ?>
                                </p>
                                <?php if (!empty($event['note'])): ?>
                                <p class="recommendation-note"><?php echo htmlspecialchars($event['note']); ?></p>
                                <?php endif; ?>
                                <span class="recommendation-more">DETAYLARI GÖR →</span>
                            </div>
                        </a>
                    </li>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </section>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

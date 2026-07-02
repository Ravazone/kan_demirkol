<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/share.php';

$type = trim($_GET['type'] ?? '');
$slug = trim($_GET['slug'] ?? '');
$item = null;

if ($type === 'film' && $slug !== '') {
    $item = getFilmBySlug($slug);
} elseif ($type === 'book' && $slug !== '') {
    $item = getBookBySlug($slug);
}

if ($item === null) {
    header('Location: ' . route('recommendations'));
    exit;
}

$pageTitle = $item['title'] . ' — Öneriler — Kan Demirkol';
$currentPage = 'recommendations';

include __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="page-inner">
        <a href="<?php echo route('recommendations'); ?>" class="back-link">← ÖNERİLERE DÖN</a>

        <?php render_share_buttons($item['title']); ?>

        <article class="work-detail recommendation-detail">
            <div class="work-detail-cover recommendation-detail-poster">
                <img src="<?php echo asset($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
            </div>
            <div class="work-detail-info">
                <header class="work-detail-header">
                    <p class="recommendation-type-badge"><?php echo $type === 'film' ? 'FİLM' : 'KİTAP'; ?></p>
                    <h1 class="work-detail-title"><?php echo htmlspecialchars(turkishUpper($item['title'])); ?></h1>
                    <p class="work-detail-meta">
                        <?php if ($type === 'film'): ?>
                        <span>Yönetmen: <?php echo htmlspecialchars($item['director']); ?></span>
                        <span class="entry-sep">|</span>
                        <span><?php echo htmlspecialchars($item['year']); ?></span>
                        <?php else: ?>
                        <span>Yazar: <?php echo htmlspecialchars($item['author']); ?></span>
                        <span class="entry-sep">|</span>
                        <span><?php echo htmlspecialchars($item['year']); ?></span>
                        <?php endif; ?>
                    </p>
                </header>

                <blockquote class="work-detail-quote">“<?php echo htmlspecialchars($item['quote']); ?>”</blockquote>

                <div class="work-detail-specs">
                    <?php if ($type === 'film'): ?>
                    <p><strong>Ülke:</strong> <?php echo htmlspecialchars($item['country']); ?></p>
                    <p><strong>Süre:</strong> <?php echo htmlspecialchars($item['duration']); ?></p>
                    <?php else: ?>
                    <p><strong>Yayınevi:</strong> <?php echo htmlspecialchars($item['publisher']); ?></p>
                    <p><strong>Sayfa:</strong> <?php echo (int) $item['pages']; ?></p>
                    <?php endif; ?>
                </div>

                <p class="recommendation-detail-note"><?php echo htmlspecialchars($item['note']); ?></p>

                <div class="work-detail-content">
                    <?php foreach ($item['content'] as $paragraph): ?>
                    <p><?php echo htmlspecialchars($paragraph); ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/share.php';

$slug = trim($_GET['slug'] ?? '');
$event = $slug !== '' ? getEventBySlug($slug) : null;

if ($event === null) {
    header('Location: ' . route('events'));
    exit;
}

$pageTitle = $event['title'] . ' — Etkinlikler — Kan Demirkol';
$currentPage = 'events';
$mediaItems = is_array($event['media'] ?? null) ? $event['media'] : [];

include __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="page-inner">
        <a href="<?php echo route('events'); ?>" class="back-link">← ETKİNLİKLERE DÖN</a>

        <?php render_share_buttons($event['title']); ?>

        <article class="work-detail event-detail">
            <div class="work-detail-cover">
                <img src="<?php echo media_asset($event['image'] ?? '', 'assets/images/book-cover.jpg'); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
            </div>
            <div class="work-detail-info">
                <header class="work-detail-header">
                    <p class="recommendation-type-badge"><?php echo htmlspecialchars(event_category_label($event)); ?></p>
                    <h1 class="work-detail-title"><?php echo htmlspecialchars(turkishUpper($event['title'])); ?></h1>
                    <p class="work-detail-meta">
                        <?php if (!empty($event['date'])): ?>
                        <span><?php echo htmlspecialchars($event['date']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($event['location'])): ?>
                        <span class="entry-sep">|</span>
                        <span><?php echo htmlspecialchars($event['location']); ?></span>
                        <?php endif; ?>
                    </p>
                </header>

                <?php if (!empty($event['note'])): ?>
                <p class="recommendation-detail-note"><?php echo htmlspecialchars($event['note']); ?></p>
                <?php endif; ?>

                <div class="work-detail-content">
                    <?php foreach ($event['content'] ?? [] as $paragraph): ?>
                    <p><?php echo htmlspecialchars($paragraph); ?></p>
                    <?php endforeach; ?>
                </div>

                <?php if ($mediaItems !== []): ?>
                <div class="event-media-gallery">
                    <h2 class="event-media-heading">Fotoğraf ve Videolar</h2>
                    <div class="event-media-grid">
                        <?php foreach ($mediaItems as $media): ?>
                        <?php
                            $type = trim((string) ($media['type'] ?? 'image'));
                            $url = trim((string) ($media['url'] ?? ''));

                            if ($url === '') {
                                continue;
                            }
                        ?>
                        <?php if ($type === 'video'): ?>
                        <?php $embedUrl = video_embed_url($url); ?>
                        <?php if ($embedUrl !== null): ?>
                        <figure class="event-media-item event-media-item--video">
                            <div class="event-video-embed">
                                <iframe src="<?php echo htmlspecialchars($embedUrl); ?>" title="<?php echo htmlspecialchars($event['title']); ?>" loading="lazy" allowfullscreen></iframe>
                            </div>
                        </figure>
                        <?php endif; ?>
                        <?php else: ?>
                        <figure class="event-media-item event-media-item--image">
                            <img src="<?php echo media_asset($url); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
                        </figure>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </article>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

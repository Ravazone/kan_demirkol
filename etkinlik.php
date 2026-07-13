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
            <?php render_media_cover($event['image'] ?? '', (string) ($event['title'] ?? ''), 'work-detail-cover', true); ?>
            <div class="work-detail-info">
                <header class="work-detail-header">
                    <?php $eventBadge = event_status_badge($event); ?>
                    <p class="recommendation-type-badge"><?php echo htmlspecialchars(event_category_label($event)); ?></p>
                    <?php if ($eventBadge !== null): ?>
                    <p class="event-status event-status--<?php echo htmlspecialchars($eventBadge['type'], ENT_QUOTES, 'UTF-8'); ?> event-status--detail">
                        <?php echo htmlspecialchars($eventBadge['label']); ?>
                    </p>
                    <?php endif; ?>
                    <h1 class="work-detail-title"><?php echo htmlspecialchars(event_list_title($event)); ?></h1>
                    <p class="work-detail-meta">
                        <?php if (!empty($event['date'])): ?>
                        <span><?php echo htmlspecialchars($event['date']); ?></span>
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
                        <?php $videoThumb = video_thumbnail_url($url); ?>
                        <figure class="event-media-item event-media-item--video">
                            <div class="event-video-embed">
                                <iframe src="<?php echo htmlspecialchars($embedUrl); ?>" title="<?php echo htmlspecialchars($event['title']); ?>" loading="lazy" allowfullscreen tabindex="-1"></iframe>
                            </div>
                            <button
                                type="button"
                                class="event-media-expand media-lightbox-trigger"
                                data-lightbox-type="video"
                                data-lightbox-src="<?php echo htmlspecialchars($embedUrl, ENT_QUOTES, 'UTF-8'); ?>"
                                <?php if ($videoThumb !== null): ?>data-lightbox-thumb="<?php echo htmlspecialchars($videoThumb, ENT_QUOTES, 'UTF-8'); ?>"<?php endif; ?>
                                aria-label="Videoyu büyüt"
                            ></button>
                        </figure>
                        <?php endif; ?>
                        <?php else: ?>
                        <?php $imageSrc = media_asset_exists($url) ? media_asset($url) : ''; ?>
                        <?php if ($imageSrc !== ''): ?>
                        <button
                            type="button"
                            class="event-media-item event-media-item--image media-lightbox-trigger"
                            data-lightbox-type="image"
                            data-lightbox-src="<?php echo htmlspecialchars($imageSrc, ENT_QUOTES, 'UTF-8'); ?>"
                            data-lightbox-thumb="<?php echo htmlspecialchars($imageSrc, ENT_QUOTES, 'UTF-8'); ?>"
                            aria-label="Görseli büyüt"
                        >
                            <img src="<?php echo htmlspecialchars($imageSrc, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
                        </button>
                        <?php endif; ?>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php
                    $mapEmbedUrl = event_map_embed_url($event);
                    $mapLinkUrl = event_map_link_url($event);
                    $locationLabel = event_location_label($event);
                ?>
                <?php if ($mapEmbedUrl !== null && $mapLinkUrl !== null): ?>
                <div class="event-location-map">
                    <h2 class="event-media-heading">Konum</h2>
                    <?php if ($locationLabel !== null): ?>
                    <p class="event-location-label"><?php echo htmlspecialchars($locationLabel); ?></p>
                    <?php endif; ?>
                    <div class="event-map-embed">
                        <iframe
                            src="<?php echo htmlspecialchars($mapEmbedUrl, ENT_QUOTES, 'UTF-8'); ?>"
                            title="<?php echo htmlspecialchars($event['title'] . ' konumu'); ?>"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>
                    <a href="<?php echo htmlspecialchars($mapLinkUrl, ENT_QUOTES, 'UTF-8'); ?>" class="event-map-link" target="_blank" rel="noopener noreferrer">Haritada aç →</a>
                </div>
                <?php endif; ?>
            </div>
        </article>
    </div>
</section>

<?php render_media_lightbox(); ?>
<script src="<?php echo asset('js/event-lightbox.js'); ?>?v=2"></script>

<?php include __DIR__ . '/includes/footer.php'; ?>

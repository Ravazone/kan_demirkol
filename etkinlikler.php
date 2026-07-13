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



        <div class="events-toolbar" data-events-toolbar>

            <div class="events-filter" role="tablist" aria-label="Etkinlik filtreleri">

                <button type="button" class="events-filter-btn is-active" data-events-filter="recommended" role="tab" aria-selected="true">Önerilen</button>

                <button type="button" class="events-filter-btn" data-events-filter="nearest" role="tab" aria-selected="false">Yakın tarih</button>

                <button type="button" class="events-filter-btn" data-events-filter="past" role="tab" aria-selected="false">Süresi geçmiş</button>

            </div>

        </div>



        <?php if ($allEvents === []): ?>

        <div class="events-empty" data-events-empty>
            <div class="events-empty__frame">
                <span class="events-empty__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                        <rect x="3.5" y="5.5" width="17" height="15" rx="1.5"></rect>
                        <line x1="3.5" y1="9.5" x2="20.5" y2="9.5"></line>
                        <line x1="8" y1="3.5" x2="8" y2="7"></line>
                        <line x1="16" y1="3.5" x2="16" y2="7"></line>
                    </svg>
                </span>
                <p class="events-empty__title">Henüz etkinlik veya duyuru eklenmemiş.</p>
                <p class="events-empty__text">Yaklaşan programlar ve duyurular burada görünecek.</p>
            </div>
        </div>

        <?php else: ?>

        <ul class="events-list recommendations-list" data-events-list>

            <?php foreach ($allEvents as $index => $event): ?>

            <?php

                $status = event_timing_status($event);

                $offset = event_day_offset($event);

                $badge = event_status_badge($event);

                $timestamp = event_date_timestamp($event);

            ?>

            <li

                class="recommendation-item event-item"

                data-event-item

                data-status="<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>"

                data-days="<?php echo $offset === null ? '' : (int) $offset; ?>"

                data-date-ts="<?php echo $timestamp === null ? '' : (int) $timestamp; ?>"

                data-sort-order="<?php echo (int) ($event['sort_order'] ?? $index); ?>"

            >

                <a href="<?php echo eventUrl($event); ?>" class="recommendation-link">

                    <?php render_media_cover($event['image'] ?? '', (string) ($event['title'] ?? ''), 'recommendation-poster'); ?>

                    <div class="recommendation-body">

                        <?php if ($badge !== null): ?>

                        <p class="event-status event-status--<?php echo htmlspecialchars($badge['type'], ENT_QUOTES, 'UTF-8'); ?>">

                            <?php if ($badge['type'] === 'countdown'): ?>

                            <span class="event-status-count" data-event-countdown="<?php echo (int) ($badge['days'] ?? 0); ?>"><?php echo htmlspecialchars($badge['label']); ?></span>

                            <?php else: ?>

                            <?php echo htmlspecialchars($badge['label']); ?>

                            <?php endif; ?>

                        </p>

                        <?php endif; ?>

                        <h3 class="recommendation-title"><?php echo htmlspecialchars(event_list_title($event)); ?></h3>

                        <p class="recommendation-meta">

                            <?php if (!empty($event['date'])): ?>

                            <span class="meta-label">Tarih:</span>

                            <?php echo htmlspecialchars($event['date']); ?>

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
        </ul>

        <div class="events-empty events-empty--filter" data-events-filter-empty hidden>
            <div class="events-empty__frame">
                <span class="events-empty__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                        <circle cx="11" cy="11" r="6.5"></circle>
                        <line x1="16.2" y1="16.2" x2="20" y2="20"></line>
                    </svg>
                </span>
                <p class="events-empty__title">Seçilen filtreye uygun etkinlik bulunmuyor.</p>
                <p class="events-empty__text">Başka bir filtre seçerek tekrar deneyin.</p>
            </div>
        </div>

        <?php endif; ?>

    </div>

</section>



<script src="<?php echo asset('js/events.js'); ?>?v=2"></script>



<?php include __DIR__ . '/includes/footer.php'; ?>


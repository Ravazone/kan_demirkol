<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Kan Demirkol — Kelimeler. İz bırakır. Sessizce.';
$currentPage = 'home';

$recentPosts = array_slice($allPosts, 0, 3);
$featuredWork = $allWorks !== [] ? $allWorks[array_rand($allWorks)] : null;
$firstHeroCopy = hero_slide_copy($heroSlides[0] ?? [], 0, $homeSettings);
$firstHeroPostUrl = hero_slide_post_url($heroSlides[0] ?? []);

$homeAboutParagraphs = [];

foreach ($aboutPage['paragraphs'] ?? [] as $paragraph) {
    $paragraph = trim((string) $paragraph);

    if ($paragraph === '') {
        continue;
    }

    $homeAboutParagraphs[] = $paragraph;

    if (count($homeAboutParagraphs) >= 2) {
        break;
    }
}

$shownAboutText = implode(' ', $homeAboutParagraphs);
$fullAboutText = about_page_text($aboutPage);
$showAboutLink = home_show_continue_link(
    $fullAboutText,
    $shownAboutText,
    home_section_char_budget('about')
);

$showWorksLink = false;

if ($featuredWork !== null) {
    $shownWorkText = trim((string) ($featuredWork['desc'] ?? ''));
    $fullWorkText = work_page_text($featuredWork);
    $showWorksLink = home_show_continue_link(
        $fullWorkText,
        $shownWorkText,
        home_section_char_budget('works')
    );
}

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-frame hero-slider" aria-label="Ana görsel">
        <div class="hero-paper-edge" aria-hidden="true"></div>
        <div class="hero-media">
            <div class="hero-slides" aria-hidden="true">
                <?php foreach ($heroSlides as $index => $slide): ?>
                <?php
                    $slideCopy = hero_slide_copy($slide, $index, $homeSettings);
                    $slidePostUrl = hero_slide_post_url($slide);
                ?>
                <div
                    class="hero-slide<?php echo $index === 0 ? ' is-active' : ''; ?>"
                    style="background-image: url('<?php echo asset($slide['image']); ?>');"
                    data-slide="<?php echo $index; ?>"
                    data-title="<?php echo htmlspecialchars($slideCopy['title'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-subtitle="<?php echo htmlspecialchars($slideCopy['subtitle'], ENT_QUOTES, 'UTF-8'); ?>"
                    data-post-url="<?php echo htmlspecialchars($slidePostUrl ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                ></div>
                <?php endforeach; ?>
            </div>
            <div class="hero-overlay" aria-hidden="true"></div>
        </div>
        <div class="hero-inner">
            <div class="hero-text">
                <h1 class="hero-title">
                    <span data-hero-title><?php echo htmlspecialchars($firstHeroCopy['title']); ?></span>
                </h1>
                <div class="hero-divider"></div>
                <p class="hero-subtitle" data-hero-subtitle><?php echo htmlspecialchars($firstHeroCopy['subtitle']); ?></p>
                <a
                    href="<?php echo htmlspecialchars($firstHeroPostUrl ?? '#'); ?>"
                    class="btn-primary btn-primary--hero"
                    data-hero-cta
                    <?php echo $firstHeroPostUrl ? '' : 'hidden'; ?>
                >İLGİLİ YAZIYI OKU →</a>
            </div>
        </div>
        <div class="hero-dots" role="tablist" aria-label="Görsel seçimi">
            <?php foreach ($heroSlides as $index => $slide): ?>
            <?php $dotCopy = hero_slide_copy($slide, $index, $homeSettings); ?>
            <button
                type="button"
                class="hero-dot<?php echo $index === 0 ? ' is-active' : ''; ?>"
                role="tab"
                aria-label="<?php echo htmlspecialchars($dotCopy['title'] !== '' ? $dotCopy['title'] : ('Slide ' . ($index + 1))); ?>"
                aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                data-slide="<?php echo $index; ?>"
            ></button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="content-grid">
    <div class="grid-inner">
        <article class="grid-col col-posts">
            <h2 class="col-title">SON YAZILAR</h2>
            <ul class="post-list">
                <?php foreach ($recentPosts as $post): ?>
                <li>
                    <a href="<?php echo postUrl($post); ?>">
                        <span class="post-date"><?php echo htmlspecialchars($post['date']); ?></span>
                        <span class="post-sep">|</span>
                        <span class="post-title"><?php echo htmlspecialchars($post['title']); ?></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
            <a href="<?php echo route('posts'); ?>" class="col-link">TÜM YAZILAR →</a>
        </article>

        <article class="grid-col col-works">
            <h2 class="col-title">ESERLERİM</h2>
            <?php if ($featuredWork !== null): ?>
            <div class="work-feature">
                <a href="<?php echo workUrl($featuredWork); ?>" class="book-cover">
                    <img src="<?php echo media_asset($featuredWork['cover'] ?? ''); ?>" alt="<?php echo htmlspecialchars($featuredWork['title']); ?>">
                </a>
                <div class="work-info">
                    <a href="<?php echo workUrl($featuredWork); ?>" class="work-text-link">
                        <h3 class="work-title"><?php echo htmlspecialchars(turkishUpper($featuredWork['title'])); ?></h3>
                        <p class="work-genre"><?php echo htmlspecialchars($featuredWork['genre']); ?></p>
                        <p class="work-desc"><?php echo htmlspecialchars($featuredWork['desc']); ?></p>
                    </a>
                    <?php if ($showWorksLink): ?>
                    <a href="<?php echo route('works'); ?>" class="col-link">ESERLERİM →</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </article>

        <article class="grid-col col-about">
            <h2 class="col-title">HAKKIMDA</h2>
            <div class="about-content">
                <div class="about-text">
                    <?php foreach ($homeAboutParagraphs as $paragraph): ?>
                    <p><?php echo htmlspecialchars($paragraph); ?></p>
                    <?php endforeach; ?>
                    <?php if ($showAboutLink): ?>
                    <a href="<?php echo route('about'); ?>" class="col-link">DEVAMINI OKU →</a>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<?php

require_once __DIR__ . '/includes/layout.php';

admin_require_login();

require_once SITE_ROOT . '/includes/analytics.php';

function admin_recent_items(array $items, int $limit = 4): array
{
    $total = count($items);

    if ($total === 0) {
        return [];
    }

    $result = [];
    $start = max(0, $total - $limit);

    for ($i = $start; $i < $total; $i++) {
        $result[] = ['item' => $items[$i], 'index' => $i];
    }

    return array_reverse($result);
}

function admin_excerpt(string $text, int $max = 90): string
{
    $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');

    if ($text === '') {
        return '';
    }

    if (mb_strlen($text) <= $max) {
        return $text;
    }

    return mb_substr($text, 0, $max) . '…';
}

function admin_slide_copy(array $slide, int $index, array $home): array
{
    $title = trim((string) ($slide['title'] ?? ''));

    if ($title === '' && $index === 0 && !empty($home['hero_title'])) {
        $title = implode(' ', (array) $home['hero_title']);
    }

    if ($title === '') {
        $title = trim((string) ($slide['alt'] ?? ''));
    }

    if ($title === '') {
        $title = 'Slide ' . ($index + 1);
    }

    $subtitle = trim((string) ($slide['subtitle'] ?? ''));

    if ($subtitle === '' && $index === 0) {
        $subtitle = trim((string) ($home['hero_subtitle'] ?? ''));
    }

    return [
        'title' => $title,
        'subtitle' => $subtitle,
    ];
}

$visits = visit_stats();
$posts = load_json('posts', []);
$works = load_json('works', []);
$notebook = load_json('notebook', []);
$films = load_json('films', []);
$books = load_json('books', []);
$hero = load_json('hero', []);
$home = load_json('home', []);

$recentPosts = admin_recent_items($posts);
$recentHero = admin_recent_items($hero);
$recentWorks = admin_recent_items($works);
$recentNotebook = admin_recent_items($notebook);
$recentBooks = admin_recent_items($books);
$recentFilms = admin_recent_items($films);

admin_render_header('Ana Sayfa', 'index');
?>

<div class="stats-grid stats-grid--wide">
    <div class="stat-card">
        <span class="stat-label">Günlük ziyaret</span>
        <strong class="stat-value"><?php echo number_format($visits['daily'], 0, ',', '.'); ?></strong>
    </div>
    <div class="stat-card">
        <span class="stat-label">30 günlük ziyaret</span>
        <strong class="stat-value"><?php echo number_format($visits['monthly'], 0, ',', '.'); ?></strong>
    </div>
    <div class="stat-card">
        <span class="stat-label">Yazılar</span>
        <strong class="stat-value"><?php echo count($posts); ?></strong>
    </div>
    <div class="stat-card">
        <span class="stat-label">Eserler</span>
        <strong class="stat-value"><?php echo count($works); ?></strong>
    </div>
    <div class="stat-card">
        <span class="stat-label">Defter</span>
        <strong class="stat-value"><?php echo count($notebook); ?></strong>
    </div>
    <div class="stat-card">
        <span class="stat-label">Öneriler</span>
        <strong class="stat-value"><?php echo count($films) + count($books); ?></strong>
    </div>
</div>

<div class="dashboard-grid">
    <section class="admin-card">
        <div class="card-title-row">
            <h2 class="card-title">Son yazılar</h2>
            <a href="<?php echo admin_route('posts'); ?>" class="card-link">Tümü →</a>
        </div>
        <ul class="mini-list">
            <?php if ($recentPosts === []): ?>
            <li class="mini-list-empty">Henüz yazı eklenmemiş.</li>
            <?php else: ?>
            <?php foreach ($recentPosts as $entry): ?>
            <?php $post = $entry['item']; ?>
            <li>
                <span><?php echo htmlspecialchars($post['date'] ?? ''); ?></span>
                <strong><?php echo htmlspecialchars($post['title'] ?? ''); ?></strong>
            </li>
            <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </section>

    <section class="admin-card">
        <div class="card-title-row">
            <h2 class="card-title">Son sliderlar</h2>
            <a href="<?php echo admin_route('home'); ?>" class="card-link">Tümü →</a>
        </div>
        <ul class="mini-list">
            <?php if ($recentHero === []): ?>
            <li class="mini-list-empty">Henüz slide eklenmemiş.</li>
            <?php else: ?>
            <?php foreach ($recentHero as $entry): ?>
            <?php $copy = admin_slide_copy($entry['item'], $entry['index'], $home); ?>
            <li>
                <strong><?php echo htmlspecialchars($copy['title']); ?></strong>
                <?php if ($copy['subtitle'] !== ''): ?>
                <p class="mini-list-excerpt"><?php echo htmlspecialchars(admin_excerpt($copy['subtitle'])); ?></p>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </section>

    <section class="admin-card">
        <div class="card-title-row">
            <h2 class="card-title">Son eserlerim</h2>
            <a href="<?php echo admin_route('works'); ?>" class="card-link">Tümü →</a>
        </div>
        <ul class="mini-list">
            <?php if ($recentWorks === []): ?>
            <li class="mini-list-empty">Henüz eser eklenmemiş.</li>
            <?php else: ?>
            <?php foreach ($recentWorks as $entry): ?>
            <?php $work = $entry['item']; ?>
            <li>
                <span><?php echo htmlspecialchars(trim(($work['genre'] ?? '') . ($work['year'] ? ' · ' . $work['year'] : ''))); ?></span>
                <strong><?php echo htmlspecialchars($work['title'] ?? ''); ?></strong>
            </li>
            <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </section>

    <section class="admin-card">
        <div class="card-title-row">
            <h2 class="card-title">Son defterimden</h2>
            <a href="<?php echo admin_route('notebook'); ?>" class="card-link">Tümü →</a>
        </div>
        <ul class="mini-list">
            <?php if ($recentNotebook === []): ?>
            <li class="mini-list-empty">Henüz not eklenmemiş.</li>
            <?php else: ?>
            <?php foreach ($recentNotebook as $entry): ?>
            <?php $note = $entry['item']; ?>
            <li>
                <span><?php echo htmlspecialchars($note['date'] ?? ''); ?></span>
                <strong><?php echo htmlspecialchars(trim($note['name'] ?? '') !== '' ? $note['name'] : admin_excerpt($note['text'] ?? '', 60)); ?></strong>
                <?php if (trim($note['name'] ?? '') !== '' && trim($note['text'] ?? '') !== ''): ?>
                <p class="mini-list-excerpt"><?php echo htmlspecialchars(admin_excerpt($note['text'] ?? '')); ?></p>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </section>

    <section class="admin-card">
        <div class="card-title-row">
            <h2 class="card-title">Son önerilen kitaplar</h2>
            <a href="<?php echo admin_route('recommendations'); ?>" class="card-link">Tümü →</a>
        </div>
        <ul class="mini-list">
            <?php if ($recentBooks === []): ?>
            <li class="mini-list-empty">Henüz kitap eklenmemiş.</li>
            <?php else: ?>
            <?php foreach ($recentBooks as $entry): ?>
            <?php $book = $entry['item']; ?>
            <li>
                <span><?php echo htmlspecialchars($book['author'] ?? ''); ?></span>
                <strong><?php echo htmlspecialchars($book['title'] ?? ''); ?></strong>
            </li>
            <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </section>

    <section class="admin-card">
        <div class="card-title-row">
            <h2 class="card-title">Son önerilen filmler</h2>
            <a href="<?php echo admin_route('recommendations'); ?>" class="card-link">Tümü →</a>
        </div>
        <ul class="mini-list">
            <?php if ($recentFilms === []): ?>
            <li class="mini-list-empty">Henüz film eklenmemiş.</li>
            <?php else: ?>
            <?php foreach ($recentFilms as $entry): ?>
            <?php $film = $entry['item']; ?>
            <li>
                <span><?php echo htmlspecialchars($film['director'] ?? ''); ?></span>
                <strong><?php echo htmlspecialchars($film['title'] ?? ''); ?></strong>
            </li>
            <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </section>
</div>

<?php admin_render_footer(); ?>

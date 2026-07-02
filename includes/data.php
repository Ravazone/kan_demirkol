<?php

require_once __DIR__ . '/storage.php';

if (!site_has_content()) {
    if (!defined('SITE_ROOT')) {
        define('SITE_ROOT', dirname(__DIR__));
    }

    require_once dirname(__DIR__) . '/admin/includes/seed.php';
    seed_site_data_if_empty();
}

$heroSlides = filter_active_items(load_json('hero', []));
$homeSettings = load_json('home', []);
$aboutPage = load_json('about', []);
$allPosts = filter_active_items(load_json('posts', []));
$allWorks = filter_active_items(load_json('works', []));
$notebookEntries = filter_active_items(load_json('notebook', []));
$filmRecommendations = filter_active_items(load_json('films', []));
$bookRecommendations = filter_active_items(load_json('books', []));
$pastEvents = filter_active_items(load_json('events_past', []));
$upcomingEvents = filter_active_items(load_json('events_upcoming', []));
$contactInfo = load_json('contact', []);
$footerSettings = load_json('footer', []);

if ($heroSlides === []) {
    $heroSlides = [
        [
            'title' => 'Kelimeler. İz bırakır. Sessizce.',
            'subtitle' => 'Yazmak, içimdeki karanlığa bir şekil verme çabası. Okumak ise, başkalarının karanlığında kendine rastlamak.',
            'image' => 'assets/images/typewriter-hero.jpg',
        ],
        [
            'title' => 'Gece notları.',
            'subtitle' => 'Sessizlikte yazılan cümleler en uzun kalır.',
            'image' => 'assets/images/man-rain.jpg',
        ],
        [
            'title' => 'Raflardaki izler.',
            'subtitle' => 'Okumak, başkasının karanlığında kendine rastlamaktır.',
            'image' => 'assets/images/book-cover.jpg',
        ],
    ];
}

function hero_slide_copy(array $slide, int $index, array $homeSettings = []): array
{
    $title = trim((string) ($slide['title'] ?? ''));

    if ($title === '' && $index === 0 && !empty($homeSettings['hero_title'])) {
        $title = implode(' ', (array) $homeSettings['hero_title']);
    }

    if ($title === '') {
        $title = trim((string) ($slide['alt'] ?? ''));
    }

    $subtitle = trim((string) ($slide['subtitle'] ?? ''));

    if ($subtitle === '' && $index === 0) {
        $subtitle = trim((string) ($homeSettings['hero_subtitle'] ?? ''));
    }

    return [
        'title' => $title,
        'subtitle' => $subtitle,
    ];
}

function hero_slide_post_url(array $slide): ?string
{
    $slug = trim((string) ($slide['post_slug'] ?? ''));

    if ($slug === '') {
        return null;
    }

    $post = getPostBySlug($slug);

    return $post ? postUrl($post) : null;
}

function home_section_char_budget(string $section): int
{
    return match ($section) {
        // col-about: ~0.88fr, 0.76rem, ~9 satır × ~38 karakter
        'about' => 340,
        // col-works açıklama alanı: kapak yanında ~5-6 satır
        'works' => 200,
        default => 300,
    };
}

function about_page_text(array $aboutPage): string
{
    $parts = [];

    foreach ($aboutPage['paragraphs'] ?? [] as $paragraph) {
        $paragraph = trim((string) $paragraph);

        if ($paragraph !== '') {
            $parts[] = $paragraph;
        }
    }

    $quote = trim((string) ($aboutPage['quote'] ?? ''));

    if ($quote !== '') {
        $parts[] = $quote;
    }

    return implode(' ', $parts);
}

function work_page_text(array $work): string
{
    $parts = [];

    $desc = trim((string) ($work['desc'] ?? ''));

    if ($desc !== '') {
        $parts[] = $desc;
    }

    $quote = trim((string) ($work['quote'] ?? ''));

    if ($quote !== '') {
        $parts[] = $quote;
    }

    foreach ($work['content'] ?? [] as $paragraph) {
        $paragraph = trim((string) $paragraph);

        if ($paragraph !== '') {
            $parts[] = $paragraph;
        }
    }

    return implode(' ', $parts);
}

function home_show_continue_link(string $fullText, string $shownText, int $charBudget): bool
{
    $fullText = trim($fullText);
    $shownText = trim($shownText);

    if ($fullText === '' || $shownText === '') {
        return false;
    }

    if (mb_strlen($fullText) > mb_strlen($shownText)) {
        return true;
    }

    return mb_strlen($fullText) > $charBudget;
}

if ($homeSettings === []) {
    $homeSettings = [
        'hero_title' => ['Kelimeler.', 'İz bırakır.', 'Sessizce.'],
        'hero_subtitle' => 'Yazmak, içimdeki karanlığa bir şekil verme çabası. Okumak ise, başkalarının karanlığında kendine rastlamak.',
        'home_about_text' => 'Kelimelerle yürümeyi seven, gözlemlemeyi yazmaktan çok yaşayan bir yazar. 1979\'da doğdum. Hâlâ öğreniyorum.',
        'home_about_image' => 'assets/images/man-rain.jpg',
        'home_about_image_alt' => 'Yağmurlu gecede bir adam',
    ];
}

if ($aboutPage === []) {
    $aboutPage = [
        'image' => 'assets/images/man-rain.jpg',
        'image_alt' => 'Kan Demirkol',
        'paragraphs' => [
            'Kelimelerle yürümeyi seven, gözlemlemeyi yazmaktan çok yaşayan bir yazar. 1979\'da doğdum. Hâlâ öğreniyorum.',
            'Yazmaya, çocukluğumda dedemin eski daktilosuna basılan tuşların sesiyle başladım. O ses hâlâ kulağımda — her cümle yazdığımda bir yankı gibi geri geliyor.',
            'Roman, öykü ve deneme türlerinde eserler veriyorum. Yazılarımda çoğunlukla yalnızlık, hafıza, gece ve sessizliğin dili üzerine duruyorum. Karanlığa şekil vermek, ışığa anlam vermekten bazen daha zordur.',
            'İstanbul\'da yaşıyorum. Sabahları kahve, geceleri mürekkep. Arada yağmur, arada suskunluk.',
        ],
        'quote' => ' Yazmak, kendime kurduğum en uzun cümle. ',
        'quote_sig' => '- k.',
    ];
}

if ($contactInfo === []) {
    $contactInfo = [
        'email' => 'info@kandemirkol.com',
        'instagram' => '#',
        'facebook' => '#',
        'youtube' => '#',
        'twitter' => '#',
        'intro' => 'Bir cümle, bir soru veya sadece sessiz bir merhaba. Buradayım.',
    ];
}

if ($footerSettings === []) {
    $footerSettings = [
        'quote' => ' Yazmak, kendime kurduğum en uzun cümle. ',
        'quote_sig' => '- k.',
        'newsletter_title' => 'YENİ YAZILARDAN HABERDAR OL',
    ];
}

function getWorkBySlug(string $slug): ?array
{
    global $allWorks;

    foreach ($allWorks as $work) {
        if (($work['slug'] ?? '') === $slug) {
            return $work;
        }
    }

    return null;
}

function getPostBySlug(string $slug): ?array
{
    global $allPosts;

    foreach ($allPosts as $post) {
        if (($post['slug'] ?? '') === $slug) {
            return $post;
        }
    }

    return null;
}

function workUrl(array $work): string
{
    return route('work', $work['slug']);
}

function postUrl(array $post): string
{
    return route('post', $post['slug']);
}

function getFilmBySlug(string $slug): ?array
{
    global $filmRecommendations;

    foreach ($filmRecommendations as $film) {
        if (($film['slug'] ?? '') === $slug) {
            return $film;
        }
    }

    return null;
}

function getBookBySlug(string $slug): ?array
{
    global $bookRecommendations;

    foreach ($bookRecommendations as $book) {
        if (($book['slug'] ?? '') === $slug) {
            return $book;
        }
    }

    return null;
}

function filmUrl(array $film): string
{
    return route('film', $film['slug']);
}

function bookUrl(array $book): string
{
    return route('book', $book['slug']);
}

function getEventBySlug(string $slug): ?array
{
    global $pastEvents, $upcomingEvents;

    foreach (array_merge($pastEvents, $upcomingEvents) as $event) {
        if (($event['slug'] ?? '') === $slug) {
            return $event;
        }
    }

    return null;
}

function eventUrl(array $event): string
{
    return route('event', $event['slug']);
}

function event_category_label(array $event): string
{
    global $pastEvents;

    foreach ($pastEvents as $pastEvent) {
        if (($pastEvent['slug'] ?? '') === ($event['slug'] ?? '')) {
            return 'Geçmiş Program';
        }
    }

    return 'Gelecek Program / Duyuru';
}

require_once __DIR__ . '/analytics.php';
track_site_visit();

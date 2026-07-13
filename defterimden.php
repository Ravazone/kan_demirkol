<?php

require_once __DIR__ . '/includes/config.php';

require_once __DIR__ . '/includes/data.php';



$pageTitle = 'Defterimden — Kan Demirkol';

$currentPage = 'notebook';



$notebookImages = [];



foreach ($notebookEntries as $entry) {

    $image = trim((string) ($entry['image'] ?? ''));



    if ($image === '') {

        continue;

    }



    $notebookImages[] = [

        'image' => $image,

        'date' => trim((string) ($entry['date'] ?? '')),

    ];

}



$hasNotebook = $notebookImages !== [];

$pageCount = count($notebookImages);

$displayDate = $notebookImages[0]['date'] ?? '';



function render_book_page(array $item, int $pageNumber, bool $isPageEnd = false): string

{

    $date = trim((string) ($item['date'] ?? ''));

    if ($isPageEnd) {

        return '<div class="book-page book-page--end" data-density="soft">'
            . '<div class="page-inner">'
            . '<div class="page-end">'
            . '<span class="page-end-line" aria-hidden="true"></span>'
            . '<p class="page-end-label">Sayfa sonu</p>'
            . '</div>'
            . '<span class="page-number">' . $pageNumber . '</span>'
            . '</div>'
            . '</div>';

    }



    $src = media_asset($item['image']);

    $alt = $date !== '' ? $date : 'Defterimden';



    return '<div class="book-page" data-density="soft">'
        . '<div class="page-inner">'
        . '<img class="note-image" src="' . htmlspecialchars($src) . '" alt="' . htmlspecialchars($alt) . '">'
        . ($date !== '' ? '<time class="page-date" datetime="' . htmlspecialchars($date) . '">' . htmlspecialchars($date) . '</time>' : '')
        . '<span class="page-number">' . $pageNumber . '</span>'
        . '</div>'
        . '</div>';

}



include __DIR__ . '/includes/header.php';

?>



<section class="page-section page-section--notebook defterimden-page">

    <div class="page-inner">

        <header class="page-header">

            <h1 class="page-title">Defterimden.</h1>

        </header>



        <?php if (!$hasNotebook): ?>

        <div class="notebook-empty">

            <p class="notebook-empty__text">Henüz içerik eklenmemiş.</p>

        </div>

        <?php else: ?>



        <div class="notebook-section">

            <div class="notebook-book" data-notebook aria-label="Açık defter">

                <div class="book-stage">

                    <div class="book-frame" aria-hidden="true">
                        <div class="book-stack book-stack--left"><span></span><span></span><span></span><span></span><span></span><span></span></div>
                        <div class="book-stack book-stack--right"><span></span><span></span><span></span><span></span><span></span><span></span></div>
                        <div class="book-spine"></div>
                    </div>

                    <div class="book-host" data-book-host>
                        <?php foreach ($notebookImages as $index => $item): ?>
                            <?php echo render_book_page($item, $index + 1); ?>
                        <?php endforeach; ?>

                        <?php if ($pageCount % 2 !== 0): ?>
                            <?php echo render_book_page([], $pageCount + 1, true); ?>
                        <?php endif; ?>
                    </div>

                    <button type="button" class="book-nav book-nav--prev" data-book-prev aria-label="Önceki sayfa"></button>
                    <button type="button" class="book-nav book-nav--next" data-book-next aria-label="Sonraki sayfa"></button>

                </div>

            </div>

            <p class="book-counter" data-book-counter aria-live="polite"></p>
            <p class="notebook-swipe-hint">Sayfayı çevirmek için sağ alt köşeden kaydırın veya okları kullanın.</p>

        </div>
        <script src="<?php echo asset('js/vendor/page-flip.browser.js'); ?>?v=1"></script>
        <script src="<?php echo asset('js/notebook.js'); ?>?v=32"></script>

        <?php endif; ?>

    </div>

</section>



<?php include __DIR__ . '/includes/footer.php'; ?>


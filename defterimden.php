<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Defterimden — Kan Demirkol';
$currentPage = 'notebook';

include __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="page-inner page-inner--narrow">
        <header class="page-header">
            <h1 class="page-title">Defterimden.</h1>
            <div class="page-divider"></div>
            <p class="page-intro">Tamamlanmamış cümleler, yarım kalan düşünceler. Defterimin kenar boşluklarından.</p>
        </header>

        <div class="notebook-list">
            <?php foreach ($notebookEntries as $entry): ?>
            <article class="notebook-item">
                <time class="notebook-date" datetime="<?php echo htmlspecialchars($entry['date']); ?>">
                    <?php echo htmlspecialchars($entry['date']); ?>
                </time>
                <p class="notebook-text"><?php echo htmlspecialchars($entry['text']); ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

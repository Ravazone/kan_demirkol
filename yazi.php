<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/share.php';

$slug = trim($_GET['slug'] ?? '');
$post = $slug !== '' ? getPostBySlug($slug) : null;

if ($post === null) {
    header('Location: ' . route('posts'));
    exit;
}

$pageTitle = $post['title'] . ' — Kan Demirkol';
$currentPage = 'posts';

include __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="page-inner page-inner--article">
        <a href="<?php echo route('posts'); ?>" class="back-link">← YAZILARA DÖN</a>

        <?php render_share_buttons($post['title']); ?>

        <article class="post-detail">
            <div class="post-detail-visual">
                <img
                    src="<?php echo asset($post['image']); ?>"
                    alt="<?php echo htmlspecialchars($post['image_alt'] ?? $post['title']); ?>"
                >
            </div>
            <div class="post-detail-body">
                <header class="post-detail-header">
                    <h1 class="post-detail-title"><?php echo htmlspecialchars($post['title']); ?>.</h1>
                    <time class="post-detail-date" datetime="<?php echo htmlspecialchars($post['date']); ?>">
                        <?php echo htmlspecialchars($post['date']); ?>
                    </time>
                    <p class="post-detail-lead"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                </header>

                <div class="post-detail-content">
                    <?php foreach ($post['content'] as $paragraph): ?>
                    <p><?php echo htmlspecialchars($paragraph); ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

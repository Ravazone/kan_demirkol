<?php

function current_page_url(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $uri = $_SERVER['REQUEST_URI'] ?? '/';

    return $scheme . '://' . $host . $uri;
}

function render_share_buttons(string $title, ?string $url = null): void
{
    $url = $url ?? current_page_url();
    $encodedUrl = rawurlencode($url);
    $encodedTitle = rawurlencode($title);

    $links = [
        'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $encodedUrl,
        'twitter' => 'https://twitter.com/intent/tweet?url=' . $encodedUrl . '&text=' . $encodedTitle,
        'whatsapp' => 'https://wa.me/?text=' . rawurlencode($title . ' ' . $url),
        'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $encodedUrl,
    ];
    ?>
    <div class="share-bar" aria-label="Paylaş">
        <span class="share-bar-label">Paylaş</span>
        <div class="share-bar-links">
            <a href="<?php echo htmlspecialchars($links['facebook']); ?>" class="share-btn share-btn--facebook" target="_blank" rel="noopener noreferrer" aria-label="Facebook'ta paylaş">Facebook</a>
            <a href="<?php echo htmlspecialchars($links['twitter']); ?>" class="share-btn share-btn--twitter" target="_blank" rel="noopener noreferrer" aria-label="X'te paylaş">X</a>
            <a href="<?php echo htmlspecialchars($links['whatsapp']); ?>" class="share-btn share-btn--whatsapp" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp'ta paylaş">WhatsApp</a>
            <a href="<?php echo htmlspecialchars($links['linkedin']); ?>" class="share-btn share-btn--linkedin" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn'de paylaş">LinkedIn</a>
            <button type="button" class="share-btn share-btn--copy" data-share-copy="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Bağlantıyı kopyala">Bağlantı</button>
        </div>
    </div>
    <?php
}

function video_embed_url(string $url): ?string
{
    $url = trim($url);

    if ($url === '') {
        return null;
    }

    if (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([a-zA-Z0-9_-]{11})#', $url, $matches) === 1) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }

    if (preg_match('#vimeo\.com/(?:video/)?(\d+)#', $url, $matches) === 1) {
        return 'https://player.vimeo.com/video/' . $matches[1];
    }

    return null;
}

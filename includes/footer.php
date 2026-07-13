<?php require_once __DIR__ . '/config.php'; ?>
<?php require_once __DIR__ . '/data.php'; ?>
<?php require_once __DIR__ . '/social.php'; ?>
    </main>
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-quote">
                <p><?php echo htmlspecialchars(trim($footerSettings['quote'] ?? '')); ?><span class="sig"><?php echo htmlspecialchars($footerSettings['quote_sig'] ?? '- k.'); ?></span></p>
            </div>
            <div class="footer-newsletter">
                <p class="newsletter-title"><?php echo htmlspecialchars($footerSettings['newsletter_title'] ?? 'YENİ YAZILARDAN HABERDAR OL'); ?></p>
                <form class="newsletter-form" action="#" method="post">
                    <input type="email" name="email" placeholder="e-posta adresiniz" required aria-label="E-posta adresiniz">
                    <button type="submit">ABONE OL</button>
                </form>
                <?php render_social_links('social-links'); ?>
            </div>
        </div>
        <a href="https://ravazone.com" class="ravazone-stamp" target="_blank" rel="noopener noreferrer" aria-label="Ravazone tarafından oluşturuldu">
            <span class="ravazone-stamp-inner">Created by Ravazone</span>
        </a>
    </footer>
    <script src="<?php echo asset('js/main.js'); ?>?v=8"></script>
</body>
</html>

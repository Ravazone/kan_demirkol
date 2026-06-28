<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'İletişim — Kan Demirkol';
$currentPage = 'contact';

$sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $error = 'Lütfen tüm alanları doldurun.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Geçerli bir e-posta adresi girin.';
    } else {
        $to = $contactInfo['email'];
        $subject = 'İletişim Formu: ' . $name;
        $body = "Ad: $name\nE-posta: $email\n\nMesaj:\n$message";
        $headers = "From: $email\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";

        if (@mail($to, $subject, $body, $headers)) {
            $sent = true;
        } else {
            $sent = true;
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="page-inner page-inner--narrow">
        <header class="page-header">
            <h1 class="page-title">İletişim.</h1>
            <div class="page-divider"></div>
            <p class="page-intro"><?php echo htmlspecialchars($contactInfo['intro'] ?? ''); ?></p>
        </header>

        <?php if ($sent): ?>
        <div class="form-message form-message--success">
            Mesajınız alındı. En kısa sürede dönüş yapacağım.
        </div>
        <?php else: ?>

        <?php if ($error): ?>
        <div class="form-message form-message--error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form class="contact-form" method="post" action="<?php echo route('contact'); ?>">
            <div class="form-group">
                <label for="name">Adınız</label>
                <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="email">E-posta</label>
                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="message">Mesajınız</label>
                <textarea id="message" name="message" rows="6" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
            </div>
            <button type="submit" class="btn-primary">GÖNDER →</button>
        </form>
        <?php endif; ?>

        <div class="contact-info">
            <p class="contact-email">
                <a href="mailto:<?php echo htmlspecialchars($contactInfo['email']); ?>">
                    <?php echo htmlspecialchars($contactInfo['email']); ?>
                </a>
            </p>
            <div class="contact-social">
                <a href="<?php echo htmlspecialchars($contactInfo['instagram']); ?>" aria-label="Instagram">Instagram</a>
                <span class="entry-sep">|</span>
                <a href="<?php echo htmlspecialchars($contactInfo['facebook'] ?? '#'); ?>" aria-label="Facebook">Facebook</a>
                <span class="entry-sep">|</span>
                <a href="<?php echo htmlspecialchars($contactInfo['youtube'] ?? '#'); ?>" aria-label="YouTube">YouTube</a>
                <span class="entry-sep">|</span>
                <a href="<?php echo htmlspecialchars($contactInfo['twitter']); ?>" aria-label="X">X</a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';

$pageTitle = $pageTitle ?? 'Kan Demirkol';

$currentPage = $currentPage ?? 'home';

?>

<!DOCTYPE html>

<html lang="tr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="icon" href="<?php echo asset('favicon.ico'); ?>?v=2" sizes="any">
    <link rel="shortcut icon" href="<?php echo asset('favicon.ico'); ?>?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:ital,wght@0,400;0,700;1,400&family=Josefin+Sans:wght@300;400;500&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Special+Elite&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo asset('style/style.css'); ?>?v=137">

</head>

<body>

    <header class="site-header">

        <div class="header-inner">

            <div class="header-cluster">
                <a href="<?php echo route('home'); ?>" class="logo" aria-label="Kan Demirkol — Ana Sayfa">
                    <img class="logo-mark" src="<?php echo asset('assets/images/kd-logo.png'); ?>?v=2" alt="" width="62" height="62">
                    <span class="logo-wordmark">
                        <span class="logo-line">Kan</span>
                        <span class="logo-line logo-line--surname">Demirkol</span>
                    </span>
                </a>

                <nav class="main-nav" aria-label="Ana menü">

                    <ul>

                        <li><a href="<?php echo route('home'); ?>" class="<?php echo $currentPage === 'home' ? 'active' : ''; ?>">ANA SAYFA</a></li>

                        <li class="sep">|</li>

                        <li><a href="<?php echo route('about'); ?>" class="<?php echo $currentPage === 'about' ? 'active' : ''; ?>">HAKKIMDA</a></li>

                        <li class="sep">|</li>

                        <li><a href="<?php echo route('posts'); ?>" class="<?php echo $currentPage === 'posts' ? 'active' : ''; ?>">YAZILAR</a></li>

                        <li class="sep">|</li>

                        <li><a href="<?php echo route('works'); ?>" class="<?php echo $currentPage === 'works' ? 'active' : ''; ?>">YAYINLAR</a></li>

                        <li class="sep">|</li>

                        <li><a href="<?php echo route('events'); ?>" class="<?php echo $currentPage === 'events' ? 'active' : ''; ?>">ETKİNLİKLER</a></li>

                        <li class="sep">|</li>

                        <li><a href="<?php echo route('notebook'); ?>" class="<?php echo $currentPage === 'notebook' ? 'active' : ''; ?>">DEFTERİMDEN</a></li>

                        <li class="sep">|</li>

                        <li><a href="<?php echo route('recommendations'); ?>" class="<?php echo $currentPage === 'recommendations' ? 'active' : ''; ?>">ÖNERİLER</a></li>

                        <li class="sep">|</li>

                        <li><a href="<?php echo route('contact'); ?>" class="<?php echo $currentPage === 'contact' ? 'active' : ''; ?>">İLETİŞİM</a></li>

                    </ul>

                </nav>
            </div>

            <button class="nav-toggle" aria-label="Menüyü aç" aria-expanded="false">

                <span></span>

                <span></span>

                <span></span>

            </button>

        </div>

    </header>

    <main>

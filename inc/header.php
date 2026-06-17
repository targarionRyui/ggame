<?php
declare(strict_types=1);

$user = current_user();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <meta name="app-base" content="<?= e(BASE_URL) ?>">
    <title><?= e($pageTitle ?? SITE_NAME) ?></title>
    <link rel="icon" href="<?= e(BASE_URL . '/batman.ico') ?>">
    <link rel="stylesheet" href="<?= e(asset('css/reset.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/fonts.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<div class="site-shell">
    <header class="header">
        <div class="container header__inner">
            <div class="header__brand">
                <a class="brand" href="<?= e(page_url()) ?>" aria-label="GGAME главная">
                    <img class="brand__icon" src="<?= e(BASE_URL . '/batman.ico') ?>" alt="">
                    <span class="brand__name">GGAME</span>
                </a>
                <button class="header__menu-btn js-menu-open" type="button">☰ Меню</button>
            </div>

            <div class="search" role="search">
                <span class="search__icon">⌕</span>
                <input class="search__input js-search-input" type="search" placeholder="Поиск..." autocomplete="off">
                <div class="search__results js-search-results" hidden></div>
            </div>

            <nav class="header__actions" aria-label="Действия">
                <a class="icon-btn" href="<?= e(page_url(['page' => 'cart'])) ?>" aria-label="Корзина">
                    <span>🧺</span>
                    <b class="cart-count js-cart-count"><?= e(cart_count()) ?></b>
                </a>
                <div class="profile">
                    <button class="icon-btn js-profile-button" type="button" aria-label="Профиль" data-logged="<?= $user ? '1' : '0' ?>">
                        <span>♙</span>
                    </button>
                    <?php if ($user): ?>
                        <div class="profile-menu js-profile-menu" hidden>
                            <strong><?= e($user['username']) ?></strong>
                            <button class="link-button js-logout" type="button">log out</button>
                        </div>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <aside class="menu-drawer js-menu-drawer" aria-hidden="true">
        <div class="menu-drawer__panel">
            <div class="menu-drawer__top">
                <strong>Меню</strong>
                <button class="menu-drawer__close js-menu-close" type="button">×</button>
            </div>
            <p class="menu-drawer__caption">Основное</p>
            <a class="menu-link js-menu-close" href="<?= e(page_url()) ?>">Главная</a>
            <a class="menu-link js-scroll-to-catalog" href="<?= e(page_url()) ?>#catalog">Каталог игр</a>
            <a class="menu-link" href="#">Отзывы клиентов</a>
            <a class="menu-link" href="#">Инструкция</a>
            <hr>
            <p class="menu-drawer__caption">Контакты и сообщество</p>
            <div class="socials socials--big">
                <a href="#" aria-label="VK">VK</a>
                <a href="#" aria-label="Discord">DC</a>
                <a href="#" aria-label="Telegram">TG</a>
            </div>
        </div>
    </aside>

    <main class="page">

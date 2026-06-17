<?php
declare(strict_types=1);

$cart = get_cart($pdo);
?>
<section class="cart-page container">
    <div class="breadcrumbs">Главная › Корзина</div>
    <h1>Ваша корзина</h1>

    <div class="cart-layout">
        <div class="cart-list js-cart-list">
            <?php if (!$cart['items']): ?>
                <div class="empty-state">
                    <h2>Корзина пустая</h2>
                    <a class="btn btn--primary" href="<?= e(page_url()) ?>#catalog">Перейти в каталог</a>
                </div>
            <?php endif; ?>

            <?php foreach ($cart['items'] as $item): ?>
                <article class="cart-item" data-game-id="<?= e($item['id']) ?>">
                    <img src="<?= e(image_url($item['image'] ?? null)) ?>" alt="<?= e($item['title']) ?>">
                    <a class="cart-item__title" href="<?= e(page_url(['page' => 'game', 'slug' => $item['slug']])) ?>"><?= e($item['title']) ?></a>
                    <strong><?= e(format_price($item['price'])) ?></strong>
                    <div class="qty">
                        <button class="js-cart-qty" type="button" data-delta="-1">-</button>
                        <span><?= e($item['qty']) ?></span>
                        <button class="js-cart-qty" type="button" data-delta="1">+</button>
                    </div>
                    <button class="link-button js-cart-remove" type="button">Удалить</button>
                </article>
            <?php endforeach; ?>
        </div>

        <aside class="cart-summary">
            <h2>Итого</h2>
            <p>Товары: <b class="js-cart-summary-count"><?= e($cart['count']) ?></b></p>
            <div class="cart-summary__line">
                <span>К оплате</span>
                <strong class="js-cart-summary-total"><?= e(format_price($cart['total'])) ?></strong>
            </div>
            <p class="cart-summary__label">Способ оплаты</p>
            <div class="payment-method">СПБ / QR-код <span>✓</span></div>
            <button class="btn btn--primary btn--wide js-checkout" type="button" <?= $cart['items'] ? '' : 'disabled' ?>>Оформить заказ</button>
            <div class="checkout-success js-checkout-success" hidden>
                <strong>Заказ оформлен</strong>
                <p>Демо-покупка прошла успешно. Ключи в учебном проекте не выдаются.</p>
            </div>
        </aside>
    </div>
</section>


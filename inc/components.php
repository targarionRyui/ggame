<?php
declare(strict_types=1);

function render_game_card(array $game): string
{
    ob_start();
    ?>
    <article class="game-card">
        <a class="game-card__image-link" href="<?= e(page_url(['page' => 'game', 'slug' => $game['slug']])) ?>">
            <img class="game-card__image" src="<?= e(image_url($game['image'] ?? null)) ?>" alt="<?= e($game['title']) ?>">
        </a>
        <div class="game-card__body">
            <a class="game-card__title" href="<?= e(page_url(['page' => 'game', 'slug' => $game['slug']])) ?>"><?= e($game['title']) ?></a>
            <div class="game-card__tags"><?= e($game['tags'] ?: 'Steam key') ?></div>
            <div class="game-card__meta">
                <span class="score score--meta">M <?= e($game['krating']) ?></span>
                <span class="score score--user">U <?= e($game['prating']) ?></span>
            </div>
        </div>
        <div class="game-card__actions">
            <a class="btn btn--ghost" href="<?= e(page_url(['page' => 'game', 'slug' => $game['slug']])) ?>">Подробнее</a>
            <button class="btn btn--buy js-add-cart" type="button" data-game-id="<?= e($game['id']) ?>">Купить</button>
            <strong class="game-card__price"><?= e(format_price($game['price'])) ?></strong>
        </div>
    </article>
    <?php

    return trim((string) ob_get_clean());
}

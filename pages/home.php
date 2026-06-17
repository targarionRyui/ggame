<?php
declare(strict_types=1);

$featured = get_featured_games($pdo, 5);
if (!$featured) {
    $featured = query_games($pdo, [], 1, 5)['items'];
}

foreach ($featured as &$featuredGame) {
    $featuredGame['media'] = get_game_media($pdo, (int) $featuredGame['id']);
    if (!$featuredGame['media']) {
        $featuredGame['media'] = [[
            'media_url' => $featuredGame['image'] ?? null,
            'alt_text' => $featuredGame['title'],
        ]];
    }
}
unset($featuredGame);

$tags = get_tags($pdo);
$priceRange = get_price_range($pdo);
$catalog = query_games($pdo, [], 1, 6);
?>
<section class="hero container" id="billboard">
    <?php if ($featured): ?>
        <div class="breadcrumbs">Главная</div>
        <div class="billboard js-billboard">
            <button class="billboard__arrow billboard__arrow--left js-billboard-prev" type="button">‹</button>
            <div class="billboard__stage">
                <?php foreach ($featured as $gameIndex => $game): ?>
                    <?php foreach ($game['media'] as $mediaIndex => $media): ?>
                        <img
                            class="billboard__image <?= $gameIndex === 0 && $mediaIndex === 0 ? 'is-active' : '' ?>"
                            src="<?= e(image_url($media['media_url'] ?? null)) ?>"
                            alt="<?= e($media['alt_text'] ?: $game['title']) ?>"
                            data-game-index="<?= e($gameIndex) ?>"
                            data-media-index="<?= e($mediaIndex) ?>"
                        >
                    <?php endforeach; ?>
                <?php endforeach; ?>
                <button class="billboard__fullscreen js-billboard-fullscreen" type="button" aria-label="Открыть на весь экран">⛶</button>
            </div>
            <button class="billboard__arrow billboard__arrow--right js-billboard-next" type="button">›</button>
            <div class="billboard__dots">
                <?php foreach ($featured as $gameIndex => $game): ?>
                    <div class="billboard__dot-group js-billboard-dot-group <?= $gameIndex === 0 ? 'is-active' : '' ?>" data-game-index="<?= e($gameIndex) ?>">
                        <?php foreach ($game['media'] as $mediaIndex => $media): ?>
                            <button
                                class="billboard__dot js-billboard-dot <?= $mediaIndex === 0 ? 'is-active' : '' ?>"
                                type="button"
                                data-game-index="<?= e($gameIndex) ?>"
                                data-media-index="<?= e($mediaIndex) ?>"
                                aria-label="Фото <?= e($mediaIndex + 1) ?>"
                            ></button>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="billboard__thumbs">
                <?php foreach ($featured as $index => $game): ?>
                    <button class="billboard__thumb js-billboard-thumb <?= $index === 0 ? 'is-active' : '' ?>" type="button" data-game-index="<?= e($index) ?>">
                        <img src="<?= e(image_url($game['image'] ?? null)) ?>" alt="<?= e($game['title']) ?>">
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="billboard-panels">
            <?php foreach ($featured as $index => $game): ?>
                <article class="feature-panel js-billboard-panel <?= $index === 0 ? 'is-active' : '' ?>" data-index="<?= e($index) ?>">
                    <div>
                        <h1><?= e($game['title']) ?></h1>
                        <div class="feature-panel__scores">
                            <span class="score-label score-label--meta">Metascore <b><?= e($game['krating']) ?></b></span>
                            <span class="score-label score-label--user">User score <b><?= e($game['prating']) ?></b></span>
                        </div>
                    </div>
                    <a class="btn btn--detail" href="<?= e(page_url(['page' => 'game', 'slug' => $game['slug']])) ?>">Подробнее</a>
                    <div class="feature-panel__buy">
                        <strong><?= e(format_price($game['price'])) ?></strong>
                        <button class="btn btn--buy js-add-cart" type="button" data-game-id="<?= e($game['id']) ?>">Купить</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">В базе пока нет игр.</div>
    <?php endif; ?>
</section>

<section class="catalog container" id="catalog">
    <h2>Каталог игр <span class="js-catalog-count">(<?= e($catalog['total']) ?>)</span></h2>

    <div class="catalog__layout">
        <aside class="filters js-filter-shell">
            <div class="filter-pages">
                <div class="filter-page filter-page--main js-filter-page-main">
                    <button class="filter-row js-open-tag-panel" type="button">
                        <span>Жанры/теги</span>
                        <b class="js-tags-summary">Любые ›</b>
                    </button>
                    <div class="filter-block">
                        <strong>Цена</strong>
                        <div class="price-range">
                            <input class="js-filter-input" type="number" name="min_price" placeholder="от <?= e($priceRange['min']) ?>" min="0">
                            <input class="js-filter-input" type="number" name="max_price" placeholder="до <?= e($priceRange['max']) ?>" min="0">
                        </div>
                    </div>
                </div>

                <div class="filter-page filter-page--tags js-filter-page-tags">
                    <div class="filter-page__top">
                        <button class="link-button js-close-tag-panel" type="button">← Жанры/теги</button>
                        <button class="link-button js-reset-tags" type="button">Сбросить</button>
                    </div>
                    <p class="filter-page__caption">Фильтр по жанрам/тегам</p>
                    <div class="tag-list">
                        <?php foreach ($tags as $tag): ?>
                            <label class="checkbox-line">
                                <input class="js-filter-tag" type="checkbox" name="tags[]" value="<?= e($tag['id']) ?>">
                                <span><?= e($tag['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </aside>

        <div class="catalog__content">
            <div class="catalog-toolbar">
                <label>
                    <span>Сортировка:</span>
                    <select class="js-sort-select" name="sort">
                        <option value="popular">сначала популярные</option>
                        <option value="price_desc">сначала дорогие</option>
                        <option value="price_asc">сначала дешевые</option>
                        <option value="title">по названию</option>
                    </select>
                </label>
                <div class="selected-tags js-selected-tags"></div>
            </div>

            <div class="game-grid js-game-grid">
                <?php foreach ($catalog['items'] as $game): ?>
                    <?= render_game_card($game) ?>
                <?php endforeach; ?>
            </div>

            <button class="show-more js-show-more" type="button" <?= $catalog['has_more'] ? '' : 'hidden' ?>>Показать еще...</button>
        </div>
    </div>
</section>

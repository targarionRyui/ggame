<?php
declare(strict_types=1);

$slug = (string) ($_GET['slug'] ?? '');
$game = $slug !== '' ? get_game_by_slug($pdo, $slug) : null;

if (!$game) {
    http_response_code(404);
    ?>
    <section class="container empty-state">
        <h1>Игра не найдена</h1>
        <a class="btn btn--primary" href="<?= e(page_url()) ?>">Вернуться на главную</a>
    </section>
    <?php
    return;
}

$media = $game['media'] ?: [['media_url' => $game['image'], 'alt_text' => $game['title']]];
?>
<section class="game-page container">
    <div class="breadcrumbs">Главная › Каталог игр › <?= e($game['title']) ?></div>

    <div class="game-page__top">
        <section class="gallery js-gallery">
            <div class="gallery__stage">
                <?php foreach ($media as $index => $item): ?>
                    <img class="gallery__image <?= $index === 0 ? 'is-active' : '' ?>" src="<?= e(image_url($item['media_url'])) ?>" alt="<?= e($item['alt_text']) ?>" data-index="<?= e($index) ?>">
                <?php endforeach; ?>
            </div>
            <div class="gallery__thumbs">
                <?php foreach ($media as $index => $item): ?>
                    <button class="gallery__thumb js-gallery-thumb <?= $index === 0 ? 'is-active' : '' ?>" type="button" data-index="<?= e($index) ?>">
                        <img src="<?= e(image_url($item['media_url'])) ?>" alt="<?= e($item['alt_text']) ?>">
                    </button>
                <?php endforeach; ?>
            </div>
        </section>

        <aside class="buy-box">
            <h1><?= e($game['title']) ?></h1>
            <p class="buy-box__caption">Особенности игры:</p>
            <div class="tag-pills">
                <?php foreach ($game['tag_list'] as $tag): ?>
                    <span><?= e($tag['name']) ?></span>
                <?php endforeach; ?>
            </div>
            <strong class="buy-box__price"><?= e(format_price($game['price'])) ?></strong>
            <button class="btn btn--buy btn--wide js-add-cart" type="button" data-game-id="<?= e($game['id']) ?>">Купить</button>
            <p class="buy-box__note">Нажимая кнопку, вы принимаете условия соглашения. Для учебного проекта ключ не создаётся.</p>
        </aside>
    </div>

    <section class="game-description">
        <h2>Об игре</h2>
        <p><?= nl2br(e($game['description'])) ?></p>
    </section>

    <section class="requirements">
        <h2>Системные требования</h2>
        <div class="requirements__grid">
            <div>
                <h3>Минимальные</h3>
                <p><b>ОС:</b> <?= e($game['mos']) ?></p>
                <p><b>Процессор:</b> <?= e($game['mcpu']) ?></p>
                <p><b>Память:</b> <?= e($game['mram']) ?></p>
                <p><b>Графика:</b> <?= e($game['mgpu']) ?></p>
                <p><b>Место:</b> <?= e($game['mstorage']) ?></p>
            </div>
            <div>
                <h3>Рекомендуемые</h3>
                <p><b>ОС:</b> <?= e($game['ros']) ?></p>
                <p><b>Процессор:</b> <?= e($game['rcpu']) ?></p>
                <p><b>Память:</b> <?= e($game['rram']) ?></p>
                <p><b>Графика:</b> <?= e($game['rgpu']) ?></p>
                <p><b>Место:</b> <?= e($game['rstorage']) ?></p>
            </div>
        </div>
    </section>
</section>


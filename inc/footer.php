<?php
declare(strict_types=1);
?>
    </main>

    <footer class="footer">
        <div class="container footer__grid">
            <div>
                <h2>Соцсети</h2>
                <div class="socials">
                    <a href="#" aria-label="VK">VK</a>
                    <a href="#" aria-label="Discord">DC</a>
                    <a href="#" aria-label="Telegram">TG</a>
                </div>
            </div>
            <div>
                <h2>Магазин</h2>
                <a href="<?= e(page_url()) ?>#catalog">Каталог игр</a>
                <a href="#">Новинки</a>
                <a href="#">Скидки</a>
            </div>
            <div>
                <h2>GGAME</h2>
                <a href="#">Публичная оферта</a>
                <a href="#">Политика конфиденциальности</a>
                <a href="#">Информация для правообладателей</a>
            </div>
            <div>
                <h2>Поддержка</h2>
                <a href="#">FAQ</a>
                <a href="#">Написать в поддержку</a>
                <a href="#">Как активировать ключ</a>
            </div>
        </div>
    </footer>
</div>

<?php require __DIR__ . '/modals.php'; ?>
<script src="<?= e(asset('js/main.js')) ?>"></script>
</body>
</html>


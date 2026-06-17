<?php
declare(strict_types=1);
?>
<div class="modal-backdrop js-auth-modal" hidden>
    <section class="auth-modal" role="dialog" aria-modal="true" aria-label="Авторизация">
        <button class="auth-modal__close js-auth-close" type="button">×</button>

        <form class="auth-form js-auth-form" data-mode="login">
            <h2>С возвращением!</h2>
            <p>Войдите в аккаунт GameGun</p>
            <label>
                <span>E-mail адрес</span>
                <input type="email" name="email" placeholder="name@example.com" required>
            </label>
            <label>
                <span>Пароль</span>
                <input type="password" name="password" placeholder="••••••••••" required>
            </label>
            <button class="btn btn--primary auth-form__submit" type="submit">Войти</button>
            <p class="auth-form__message js-auth-message"></p>
            <p class="auth-form__switch">Нет аккаунта? <button class="link-button js-auth-switch" type="button" data-target="register">Создать аккаунт</button></p>
        </form>

        <form class="auth-form auth-form--hidden js-auth-form" data-mode="register">
            <h2>Регистрация</h2>
            <p>Присоединяйтесь к сообществу</p>
            <label>
                <span>Имя пользователя</span>
                <input type="text" name="username" placeholder="Groza_12old" minlength="2" maxlength="100" required>
            </label>
            <label>
                <span>E-mail адрес</span>
                <input type="email" name="email" placeholder="name@example.com" required>
            </label>
            <label>
                <span>Пароль</span>
                <input type="password" name="password" placeholder="••••••••••" minlength="6" required>
            </label>
            <button class="btn btn--primary auth-form__submit" type="submit">Создать аккаунт</button>
            <p class="auth-form__message js-auth-message"></p>
            <p class="auth-form__switch">Уже есть аккаунт? <button class="link-button js-auth-switch" type="button" data-target="login">Войти в профиль</button></p>
        </form>
    </section>
</div>


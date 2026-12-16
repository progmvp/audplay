
<?php
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: microphone=(self)');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Аудиоредактор — проекта PODBERIMUZYKU.RU</title>
    <meta name="description" content="Онлайн-аудиоредактор для работы со звуковыми файлами.">
    <meta name="theme-color" content="#24292e">

    <!-- Favicon -->
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon.ico" sizes="any">

    <!-- Apple -->
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180">

    <!-- Android / PWA -->
    <link rel="icon" href="/icon-192.png" type="image/png" sizes="192x192">
    <link rel="icon" href="/icon-512.png" type="image/png" sizes="512x512">
    <link rel="manifest" href="/manifest.json">

    <!-- CSS -->
    <link rel="stylesheet" href="./assets/css/site-layout.css">
    <link rel="stylesheet" href="./assets/css/audio-editor.css">

    <!-- JavaScript -->
    <script src="./assets/js/audio-editor.js" defer></script>
    <script src="./assets/js/site-navigation.js" defer></script>
</head>
<body>

<div class="site-shell">

    <header class="site-header">
        <div class="site-header__inner">

            <a class="site-logo" href="/" aria-label="Аудиоредактор — проекта PODBERIMUZYKU.RU">
                <img src="./assets/images/logo-light.svg" alt="PODBERIMUZYKU.RU — онлайн-аудиоредактор" class="site-logo__image">

                <span class="site-logo__text">
                    <span class="site-logo__title">ОНЛАЙН-АУДИОРЕДАКТОР</span>
                    <span class="site-logo__subtitle"><sub>(бесплатный)</sub></span>
                </span>
            </a>

            <nav class="site-nav" aria-label="Основная навигация">
                <a href="#editor">Редактор</a>
                <a href="#about">О редакторе</a>
                <a href="#help">Помощь</a>
            </nav>

            <button
                class="site-menu-toggle"
                type="button"
                aria-label="Открыть меню сайта"
                aria-expanded="false"
                aria-controls="site-menu"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>
    </header>

    <div class="site-menu-backdrop" hidden></div>

    <div class="site-menu" id="site-menu" aria-hidden="true">

        <div class="site-menu__header">
            <button
                class="site-menu__close"
                type="button"
                aria-label="Закрыть меню сайта"
            >
                <span></span>
                <span></span>
            </button>
        </div>

        <nav class="site-menu__nav" aria-label="Навигация сайта">
            <a href="#editor">Редактор</a>
            <a href="#about">О редакторе</a>
            <a href="#help">Помощь</a>
        </nav>

    </div>

    <main class="site-main">

        <section class="site-editor" id="editor">
            <div class="app"></div>
        </section>

        <section class="site-info" id="about">
            <h1>Онлайн-аудиоредактор</h1>
            <p>
                Инструмент для редактирования и обработки аудиофайлов
                прямо в браузере.
            </p>
        </section>

        <section class="site-help" id="help">
            <h2>Помощь</h2>
            <p>
                Здесь позднее разместим краткую информацию
                по использованию редактора.
            </p>
        </section>

    </main>

    <footer class="site-footer">
        <div class="site-footer__inner">

            <div class="site-footer__advertising">
                <!-- Место для рекламных блоков -->
            </div>

            <nav class="site-footer__nav" aria-label="Дополнительная навигация">
                <a href="/privacy.php">Политика конфиденциальности</a>
                <a href="/terms.php">Пользовательское соглашение</a>
                <a href="/contacts.php">Контакты</a>
            </nav>

            <div class="site-footer__content">
                <span class="copyright">
                    Все права защищены. &copy; <?=date('Y', time());?>
                    <a href="https://podberimuzyku.ru">PODBERIMUZYKU.RU</a>
                </span>
            </div>

        </div>
    </footer>

</div>

</body>
</html>

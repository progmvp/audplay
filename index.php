<?php
$pageTitle = 'Аудиоредактор — проекта PODBERIMUZYKU.RU';
$pageDescription = 'Бесплатный онлайн-аудиоредактор для редактирования и обработки звуковых файлов.';
$isEditorPage = true;

require_once __DIR__ . '/includes/page-head.php';
require_once __DIR__ . '/includes/site-header.php';
?>

<main class="site-main">

    <section class="site-editor" id="editor">
        <div class="app"></div>
    </section>

</main>

<?php
require_once __DIR__ . '/includes/site-footer.php';
require_once __DIR__ . '/includes/page-end.php';
?>

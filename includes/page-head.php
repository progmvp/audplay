<?php
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: microphone=(self)');

$pageTitle = $pageTitle ?? 'Аудиоредактор — MP3-WAV PODBERIMUZYKU.RU';
$pageDescription = $pageDescription ?? 'Бесплатный онлайн-аудиоредактор для работы со звуковыми файлами.';

$isEditorPage = $isEditorPage ?? false;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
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

    <!-- Общие стили сайта -->
    <link rel="stylesheet" href="/assets/css/site-layout.css">

    <?php if ($isEditorPage): ?>
        <!-- Стили редактора -->
        <link rel="stylesheet" href="/assets/css/audio-editor.css">

        <!-- Скрипт редактора -->
        <script src="/assets/js/audio-editor.js" defer></script>
    <?php endif; ?>

    <!-- Общая навигация -->
    <script src="/assets/js/site-navigation.js" defer></script>
</head>
<body>

<div class="site-shell">
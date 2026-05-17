<?php
// Отримуємо колір фону із сесії (за замовчуванням білий #FFFFFF)
$bgColor = $_SESSION['bg_color'] ?? '#FFFFFF';

// Отримуємо ім'я та стать із Cookie для вітання
$cookieName = $_COOKIE['user_name'] ?? '';
$cookieGender = $_COOKIE['user_gender'] ?? '';
$greeting = '';

if (!empty($cookieName)) {
    $prefix = ($cookieGender === 'ЖІН') ? 'пані' : 'пане';
    $greeting = "Вітаємо Вас, $prefix " . htmlspecialchars($cookieName);
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?> — Pizzeria</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { background-color: <?= $bgColor ?>; }
    </style>
</head>
<body>
<header class="site-header">
    <div class="header-container">
        <div class="logo">🍕 Pizzeria</div>
        <nav class="main-nav">
            <a href="./">Головна</a>
            <a href="regform">Реєстрація</a>
            <a href="reqview">Параметри</a>
            <a href="settings">Налаштування</a>
        </nav>
        <?php if (!empty($greeting)): ?>
            <div class="user-greeting"><?= $greeting ?></div>
        <?php endif; ?>
    </div>
</header>
<main class="page-content">

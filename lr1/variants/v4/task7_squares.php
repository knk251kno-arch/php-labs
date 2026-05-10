<?php
/**
 * Завдання 6: Цикли
 *
 * 10 червоних квадратів на чорному тлі (по 5 у рядку)
 */

require_once dirname(__DIR__, 3) . '/shared/helpers/dev_reload.php';

function generateSquaresGrid(int $n): string
{
    // Черный фон и флекс-контейнер для автоматического переноса элементов
    $html = "<div style='
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
        align-content: center;
        width: 100vw;
        height: 100vh;
        background: #000000;
        box-sizing: border-box;
        padding: 50px;
    '>";

    for ($i = 0; $i < $n; $i++) {
        // Ограничиваем ширину контейнера на каждые 5 элементов с учетом gap (5 * 100px + 4 * 30px = 620px)
        // Чтобы они гарантированно переносились по 5 штук в ряд
        if ($i === 0) {
            $html .= "<div style='display: flex; flex-wrap: wrap; gap: 30px; width: 620px; justify-content: center;'>";
        }

        $html .= "<div style='
            width: 100px;
            height: 100px;
            background: #ef4444;
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.5);
            border-radius: 4px;
        '></div>";
    }

    $html .= "</div></div>";
    return $html;
}

$n = 10;
$squares = generateSquaresGrid($n);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 6 — Червоні квадрати</title>
    <link rel="stylesheet" href="../../demo/demo.css">
</head>
<body class="task7-circles-body">
    <header class="header-fixed" style="background: rgba(20, 20, 20, 0.85); border-bottom: 1px solid #333;">
        <div class="header-left">
            <a href="/" class="header-btn">Головна</a>
            <a href="index.php" class="header-btn">← Варіант 4</a>
            <a href="/lr1/demo/task7_squares.php?from=v4" class="header-btn header-btn-demo">Demo</a>
        </div>
        <div class="header-center"></div>
        <div class="header-right" style="color: #ef4444;">В-4 / Завд. 6</div>
    </header>

    <?= $squares ?>

    <div class="circles-func" style="background: rgba(20, 20, 20, 0.8); border: 1px solid #333;">generateSquaresGrid(<?= $n ?>)</div>
    <div class="circles-counter" style="background: rgba(20, 20, 20, 0.8); border: 1px solid #333;">🟥 Квадратів: <?= $n ?> (5 в ряд)</div>

    <?= devReloadScript() ?>
</body>
</html>

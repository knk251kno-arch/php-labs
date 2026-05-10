<?php
/**
 * Завдання 6.1: Цикли
 *
 * Таблиця: 6 x 3 комірок різного кольору
 */

require_once dirname(__DIR__, 3) . '/shared/helpers/dev_reload.php';

function generateRandomColoredTable(int $rows, int $cols): string
{
    $html = "<table class='chessboard' style='margin: 20px auto; border-collapse: collapse;'>";
    for ($i = 0; $i < $rows; $i++) {
        $html .= "<tr>";
        for ($j = 0; $j < $cols; $j++) {
            // Генерируем случайный HEX-цвет для каждой отдельной ячейки
            $randomColor = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
            $html .= "<td style='background-color:{$randomColor}; width: 80px; height: 80px; border: 2px solid #333;'></td>";
        }
        $html .= "</tr>";
    }
    $html .= "</table>";
    return $html;
}

$rows = 6;
$cols = 3;

$table = generateRandomColoredTable($rows, $cols);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 6.1 — Кольорова таблиця</title>
    <link rel="stylesheet" href="../../demo/demo.css">
</head>
<body class="task7-table-body body-with-header">
    <header class="header-fixed">
        <div class="header-left">
            <a href="/" class="header-btn">Головна</a>
            <a href="index.php" class="header-btn">← Варіант 4</a>
            <a href="/lr1/demo/task7_table.php?from=v4" class="header-btn header-btn-demo">Demo</a>
        </div>
        <div class="header-center"></div>
        <div class="header-right">В-4 / Завд. 6.1</div>
    </header>

    <h1>🎨 Кольорова таблиця <?= $rows ?>x<?= $cols ?></h1>
    <div class="params">generateRandomColoredTable(<?= $rows ?>, <?= $cols ?>)</div>

    <?= $table ?>

    <?= devReloadScript() ?>
</body>
</html>


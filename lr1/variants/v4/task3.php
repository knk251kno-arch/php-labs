<?php
/**
 * Завдання 2: Конвертер валют (UAH → USD)
 *
 * 3200 грн → долар, курс 40.80
 */
require_once __DIR__ . '/layout.php';

function convertUahToUsd(float $uah, float $rate): float
{
    return round($uah / $rate, 2);
}

// Вхідні дані (варіант 4)
$uah = 3200;
$rate = 40.80;

$usdResult = convertUahToUsd($uah, $rate);

$content = '<div class="card">
    <h2>💵 Конвертер UAH → USD</h2>
    <p><strong>Курс:</strong> 1 USD = ' . $rate . ' грн</p>
    <div class="result" style="background:#e0f2fe; border-left-color:#0284c7;">
        ' . $uah . ' грн. можна обміняти на ' . $usdResult . ' долар
    </div>
    <p class="info">convertUahToUsd(' . $uah . ', ' . $rate . ') = ' . $usdResult . '</p>
</div>';

renderVariantLayout($content, 'Завдання 2', 'task2-body');


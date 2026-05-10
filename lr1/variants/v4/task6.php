<?php
/**
 * Завдання 5: Тризначне число
 *
 * Число 365: сума цифр=14, зворотне=563, найменше число=356
 */
require_once __DIR__ . '/layout.php';

function sumOfDigits(int $number): int
{
    $d1 = (int) floor($number / 100);
    $d2 = (int) floor(($number % 100) / 10);
    $d3 = $number % 10;
    return $d1 + $d2 + $d3;
}

function reverseNumber(int $number): int
{
    $d1 = (int) floor($number / 100);
    $d2 = (int) floor(($number % 100) / 10);
    $d3 = $number % 10;
    return $d3 * 100 + $d2 * 10 + $d1;
}

function smallestNumberFromDigits(int $number): int
{
    $d1 = (int) floor($number / 100);
    $d2 = (int) floor(($number % 100) / 10);
    $d3 = $number % 10;
    
    $digits = [$d1, $d2, $d3];
    sort($digits); // Сортируем цифры от меньшей к большей
    
    return $digits[0] * 100 + $digits[1] * 10 + $digits[2];
}

// Вхідні дані (варіант 4)
$number = 365;

$d1 = (int)($number / 100);
$d2 = (int)(($number % 100) / 10);
$d3 = $number % 10;

$sum = sumOfDigits($number);
$reversed = reverseNumber($number);
$smallest = smallestNumberFromDigits($number);

$content = '<div class="task5-container">
    <div class="card">
        <h3>🔢 Тризначне число</h3>
        <div class="number-display">' . $number . '</div>
        <div class="digits-row">
            <div class="digit-box">' . $d1 . '</div>
            <div class="digit-box">' . $d2 . '</div>
            <div class="digit-box">' . $d3 . '</div>
        </div>
    </div>

    <div class="card" style="margin-top:20px;">
        <h3>📊 Результати</h3>
        <div class="result-row">
            <div>
                <span>1. Сума цифр</span>
                <div class="func">sumOfDigits(' . $number . ')</div>
            </div>
            <span class="result-value">' . $sum . '</span>
        </div>
        <div class="result-row">
            <div>
                <span>2. Зворотне число</span>
                <div class="func">reverseNumber(' . $number . ')</div>
            </div>
            <span class="result-value">' . $reversed . '</span>
        </div>
        <div class="result-row">
            <div>
                <span>3. Найменше число</span>
                <div class="func">smallestNumberFromDigits(' . $number . ')</div>
            </div>
            <span class="result-value" style="color:#0284c7;">' . $smallest . '</span>
        </div>
    </div>
</div>';

renderVariantLayout($content, 'Завдання 5', 'task5-body');

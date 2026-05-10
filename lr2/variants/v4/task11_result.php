<?php
/**
 * Завдання 11: Калькулятор — результати обчислень
 *
 * Варіант 4: X = 5, Y = 3
 */
require_once __DIR__ . '/layout.php';

function my_sin(float $x): float { return sin($x); }
function my_cos(float $x): float { return cos($x); }
function my_tan(float $x): float { return tan($x); }

function my_tg(float $x): string|float
{
    $cosX = cos($x);
    if (abs($cosX) < 1e-10) {
        return 'Не визначено (cos(x) = 0)';
    }
    return sin($x) / $cosX;
}

function my_pow(float $x, float $y): float { return pow($x, $y); }

function my_factorial(int $n): string|int
{
    if ($n < 0) return 'Не визначено (x < 0)';
    if ($n > 20) return 'Занадто велике число (x > 20)';
    if ($n <= 1) return 1;
    return $n * my_factorial($n - 1);
}

// --- Обробка ---
$x = isset($_POST['x']) ? (float)$_POST['x'] : null;
$y = isset($_POST['y']) ? (float)$_POST['y'] : null;

if ($x === null || $y === null) {
    header('Location: task11_calc.php');
    exit;
}

// Обчислення
$results = [
    ['func' => 'sin', 'expression' => "sin($x)", 'value' => my_sin($x)],
    ['func' => 'cos', 'expression' => "cos($x)", 'value' => my_cos($x)],
    ['func' => 'tg', 'expression' => "tan($x)", 'value' => my_tan($x)],
    ['func' => 'my_tg', 'expression' => "sin($x)/cos($x)", 'value' => my_tg($x)],
    ['func' => 'Степінь', 'expression' => "{$x}^{$y}", 'value' => my_pow($x, $y)],
    ['func' => 'Факторіал', 'expression' => (int)$x . '!', 'value' => my_factorial((int)$x)],
];

ob_start();
?>
<div class="demo-card demo-card-wide">
    <h2>Результати обчислень (Варіант 4)</h2>

    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div class="demo-result demo-result-info" style="flex: 1;">
            <h3>X</h3>
            <div class="demo-result-value"><?= htmlspecialchars((string)$x) ?></div>
        </div>
        <div class="demo-result demo-result-info" style="flex: 1;">
            <h3>Y</h3>
            <div class="demo-result-value"><?= htmlspecialchars((string)$y) ?></div>
        </div>
    </div>

    <table class="demo-table" style="width:100%;">
        <thead>
            <tr>
                <th>Функція</th>
                <th>Вираз</th>
                <th>Результат</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
            <tr>
                <td><strong><?= htmlspecialchars($row['func']) ?></strong></td>
                <td><code><?= htmlspecialchars($row['expression']) ?></code></td>
                <td>
                    <?php
                    if (is_string($row['value'])) {
                        echo '<span class="demo-tag demo-tag-error">' . htmlspecialchars($row['value']) . '</span>';
                    } else {
                        // Для тригонометрії округлюємо до 4 знаків, для степеня/факторіала виводимо ціле число
                        echo (in_array($row['func'], ['sin', 'cos', 'tg', 'my_tg'])) ? round($row['value'], 4) : $row['value'];
                    }
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="flex-buttons mt-15" style="display: flex; gap: 10px; margin-top: 20px;">
        <a href="task11_calc.php?x=<?= urlencode((string)$x) ?>&y=<?= urlencode((string)$y) ?>" class="btn-secondary" style="text-decoration: none; padding: 8px 12px; border: 1px solid #ccc; border-radius:4px;">Назад до калькулятора</a>
        <a href="task11_calc.php" class="btn-secondary" style="text-decoration: none; padding: 8px 12px; border: 1px solid #ccc; border-radius:4px;">Нові значення</a>
    </div>

    <div class="demo-code" style="margin-top: 20px;">
// Function/func.php
$x = <?= $x ?>; $y = <?= $y ?>;
my_sin($x) = <?= round($results[0]['value'], 4) ?>; my_cos($x) = <?= round($results[1]['value'], 4) ?>;
my_tan($x) = <?= round($results[2]['value'], 4) ?>; my_pow($x, $y) = <?= $results[4]['value'] ?>;
my_factorial(<?= (int)$x ?>) = <?= $results[5]['value'] ?>
    </div>
</div>
<?php
$content = ob_get_clean();
renderVariantLayout($content, 'Завдання 11');

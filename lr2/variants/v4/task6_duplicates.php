<?php
/**
 * Завдання 6: Пошук дублікатів
 *
 * Варіант 4: Масив: [14, 6, 10, 14, 22, 6, 18, 10, 25, 22] → [14, 6, 10, 22]
 */
require_once __DIR__ . '/layout.php';

/**
 * Знаходить елементи, які повторюються в масиві (дублікати)
 */
function findDuplicates(array $arr): array
{
    if (empty($arr)) {
        return [];
    }

    $counts = array_count_values($arr);
    $duplicates = [];

    foreach ($counts as $value => $count) {
        if ($count > 1) {
            $duplicates[] = $value;
        }
    }

    return $duplicates;
}

// Обробка форми (варіант 4)
$input = $_POST['array'] ?? '14, 6, 10, 14, 22, 6, 18, 10, 25, 22';
$submitted = isset($_POST['array']) || (isset($input) && !isset($_POST['array']));

$arr = array_map('trim', explode(',', $input));
$arr = array_filter($arr, fn($v) => $v !== '');

$duplicates = findDuplicates($arr);

ob_start();
?>
<div class="demo-card">
    <h2>Пошук дублікатів у масиві</h2>
    <p class="demo-subtitle">Знаходить елементи, які зустрічаються в масиві більше одного разу</p>

    <form method="post" class="demo-form">
        <div>
            <label for="array">Масив (через кому)</label>
            <input type="text" id="array" name="array" value="<?= htmlspecialchars($input) ?>" placeholder="14, 6, 10, 14">
        </div>
        <button type="submit" class="btn-submit">Знайти дублікати</button>
    </form>

    <?php if (!empty($arr)): ?>
    <div class="demo-section">
        <h3>Вхідний масив</h3>
        <div class="array-display">
            <?php foreach ($arr as $item): ?>
            <span class="array-item <?= in_array($item, $duplicates) ? 'array-item-unique' : '' ?>"><?= htmlspecialchars($item) ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (!empty($duplicates)): ?>
    <div class="demo-result">
        <h3>Виявлені дублікати</h3>
        <div class="demo-result-value">[<?= implode(', ', array_map(fn($d) => htmlspecialchars($d), $duplicates)) ?>]</div>
    </div>

    <div class="demo-section">
        <h3>Частота повторення елементів</h3>
        <table class="demo-table">
            <thead>
                <tr>
                    <th>Елемент</th>
                    <th>Кількість згадок</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $counts = array_count_values($arr);
                arsort($counts);
                foreach ($counts as $value => $count):
                ?>
                <tr>
                    <td><?= htmlspecialchars($value) ?></td>
                    <td><?= $count ?></td>
                    <td>
                        <?php if ($count > 1): ?>
                        <span class="demo-tag demo-tag-success">Дублікат (<?= $count ?>×)</span>
                        <?php else: ?>
                        <span class="demo-tag demo-tag-primary">Унікальний</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="demo-result demo-result-info">
        <h3>Результат</h3>
        <div class="demo-result-value">Дублікатів не знайдено, всі елементи унікальні.</div>
    </div>
    <?php endif; ?>

    <div class="demo-code">findDuplicates([<?= htmlspecialchars(implode(', ', $arr)) ?>])
// Результат: [<?= htmlspecialchars(implode(', ', $duplicates)) ?>]</div>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
renderVariantLayout($content, 'Завдання 6');

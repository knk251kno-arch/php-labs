<?php
/**
 * Завдання 2: Сортування міст за алфавітом
 *
 * Варіант 4: sort — за алфавітом (від А до Я)
 */
require_once __DIR__ . '/layout.php';

/**
 * Сортує міста у прямому алфавітному порядку
 */
function sortCitiesAlphabetically(string $input): array
{
    $cities = array_filter(array_map('trim', explode(' ', $input)));
    sort($cities);
    return $cities;
}

// Вхідні дані (варіант 4)
$input = $_POST['cities'] ?? '';
$submitted = isset($_POST['cities']);
$defaultCities = 'Львів Чернівці Тернопіль Калуш Стрий Коломия Дрогобич Трускавець';

if (!$submitted) {
    $input = $defaultCities;
}

$sorted = sortCitiesAlphabetically($input);

ob_start();
?>
<div class="demo-card">
    <h2>Сортування міст (за алфавітом)</h2>
    <p class="demo-subtitle">Введіть назви міст через пробіл — сортування від А до Я</p>

    <form method="post" class="demo-form">
        <div>
            <label for="cities">Міста (через пробіл)</label>
            <input type="text" id="cities" name="cities" value="<?= htmlspecialchars($input) ?>" placeholder="Львів Чернівці Тернопіль">
        </div>
        <button type="submit" class="btn-submit">Сортувати</button>
    </form>

    <?php if (!empty($sorted)): ?>
    <div class="demo-section">
        <h3>Вхідні дані</h3>
        <div class="array-display">
            <?php foreach (array_filter(array_map('trim', explode(' ', $input))) as $city): ?>
            <span class="array-item"><?= htmlspecialchars($city) ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="array-arrow">↓</div>

    <div>
        <h3 class="demo-section-title-success">Відсортовані (А→Я)</h3>
        <div class="array-display">
            <?php foreach ($sorted as $city): ?>
            <span class="array-item array-item-unique"><?= htmlspecialchars($city) ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="demo-code">sortCitiesAlphabetically("<?= htmlspecialchars($input) ?>")
// sort() — прямий алфавітний порядок
// Результат: [<?= htmlspecialchars(implode(', ', array_map(fn($c) => "\"$c\"", $sorted))) ?>]</div>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
renderVariantLayout($content, 'Завдання 2');

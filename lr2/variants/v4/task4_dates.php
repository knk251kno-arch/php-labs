<?php
/**
 * Завдання 4: Різниця дат
 *
 * Варіант 4: Дати: 20-09-2023 та 05-03-2025 → 532 днів (76 тижнів і 0 днів)
 */
require_once __DIR__ . '/layout.php';

function dateDifference(string $date1, string $date2): int|false
{
    $d1 = DateTime::createFromFormat('d-m-Y', $date1);
    $d2 = DateTime::createFromFormat('d-m-Y', $date2);

    if (!$d1 || !$d2) {
        return false;
    }

    $interval = $d1->diff($d2);
    return $interval->days;
}

function isValidDate(string $date): bool
{
    $d = DateTime::createFromFormat('d-m-Y', $date);
    return $d && $d->format('d-m-Y') === $date;
}

/**
 * Повертає назву дня тижня українською
 */
function getWeekdayUkrainian(string $date): string
{
    $days = [
        'Monday' => 'понеділок',
        'Tuesday' => 'вівторок',
        'Wednesday' => 'середа',
        'Thursday' => 'четвер',
        'Friday' => 'п\'ятниця',
        'Saturday' => 'субота',
        'Sunday' => 'неділя',
    ];
    $d = DateTime::createFromFormat('d-m-Y', $date);
    if (!$d) {
        return '';
    }
    return $days[$d->format('l')] ?? '';
}

// Вхідні дані (варіант 4)
$date1 = $_POST['date1'] ?? '20-09-2023';
$date2 = $_POST['date2'] ?? '05-03-2025';
$submitted = isset($_POST['date1']) || (isset($date1) && !isset($_POST['date1']));

$error = '';
$days = null;
$weeks = 0;
$remainingDays = 0;

if ($date1 !== '' && $date2 !== '') {
    if (!isValidDate($date1)) {
        $error = "Перша дата має невірний формат. Використовуйте ДД-ММ-РРРР";
    } elseif (!isValidDate($date2)) {
        $error = "Друга дата має невірний формат. Використовуйте ДД-ММ-РРРР";
    } else {
        $days = dateDifference($date1, $date2);
        if ($days !== false) {
            $weeks = (int) floor($days / 7);
            $remainingDays = $days % 7;
        }
    }
}

ob_start();
?>
<div class="demo-card">
    <h2>Різниця дат</h2>
    <p class="demo-subtitle">Кількість днів між датами, переведена у тижні та дні</p>

    <form method="post" class="demo-form">
        <div class="form-row">
            <div>
                <label for="date1">Перша дата</label>
                <input type="text" id="date1" name="date1" value="<?= htmlspecialchars($date1) ?>" placeholder="ДД-ММ-РРРР">
            </div>
            <div>
                <label for="date2">Друга дата</label>
                <input type="text" id="date2" name="date2" value="<?= htmlspecialchars($date2) ?>" placeholder="ДД-ММ-РРРР">
            </div>
        </div>
        <button type="submit" class="btn-submit">Обчислити</button>
    </form>

    <?php if ($error): ?>
    <div class="demo-result demo-result-error">
        <h3>Помилка</h3>
        <div class="demo-result-value"><?= htmlspecialchars($error) ?></div>
    </div>
    <?php elseif ($days !== null): ?>
    <div class="demo-result">
        <h3>Різниця</h3>
        <div class="demo-result-value"><?= $days ?> днів (<?= $weeks ?> тижнів і <?= $remainingDays ?> днів)</div>
    </div>

    <div class="demo-section">
        <h3>Деталі</h3>
        <table class="demo-table">
            <tr>
                <td class="demo-table-label">Дата 1</td>
                <td>
                    <span class="demo-tag demo-tag-primary"><?= htmlspecialchars($date1) ?></span>
                    — <?= htmlspecialchars(getWeekdayUkrainian($date1)) ?>
                </td>
            </tr>
            <tr>
                <td class="demo-table-label">Дата 2</td>
                <td>
                    <span class="demo-tag demo-tag-primary"><?= htmlspecialchars($date2) ?></span>
                    — <?= htmlspecialchars(getWeekdayUkrainian($date2)) ?>
                </td>
            </tr>
            <tr>
                <td class="demo-table-label">У тижнях</td>
                <td><span class="demo-tag demo-tag-success"><?= $weeks ?> тижнів і <?= $remainingDays ?> днів</span></td>
            </tr>
        </table>
    </div>

    <div class="demo-code">dateDifference("<?= htmlspecialchars($date1) ?>", "<?= htmlspecialchars($date2) ?>")
// Результат: <?= $days ?> днів
// Перерахунок: <?= $weeks ?> тижнів і <?= $remainingDays ?> днів</div>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
renderVariantLayout($content, 'Завдання 4');

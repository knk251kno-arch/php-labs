<?php
/**
 * Завдання 9: Асоціативний масив
 *
 * Варіант 4: ім'я => вік
 * Сортування: ksort (за іменем), asort (за віком)
 */
require_once __DIR__ . '/layout.php';

/**
 * Сортує асоціативний масив за іменами (ключами)
 */
function sortByName(array $people): array
{
    uksort($people, function ($a, $b) {
        $alphabet = 'АБВГҐДЕЄЖЗИІЇЙКЛМНОПРСТУФХЦЧШЩЬЮЯабвгґдеєжзиіїйклмнопрстуфхцчшщьюя';
        $posA = mb_strpos($alphabet, mb_substr($a, 0, 1, 'UTF-8'), 0, 'UTF-8');
        $posB = mb_strpos($alphabet, mb_substr($b, 0, 1, 'UTF-8'), 0, 'UTF-8');
        
        if ($posA === false) return 1;
        if ($posB === false) return -1;
        
        return $posA <=> $posB;
    });
    return $people;
}

/**
 * Сортує асоціативний масив за віком (значеннями)
 */
function sortByAge(array $people): array
{
    asort($people);
    return $people;
}

// Дані (варіант 4)
$people = [
    "Вікторія" => 27,
    "Ігор" => 39,
    "Лариса" => 55,
    "Максим" => 21,
    "Надія" => 48,
    "Степан" => 32,
];

// Обробка
$sortBy = $_POST['sort'] ?? $_GET['sort'] ?? 'name';
$sorted = $sortBy === 'age' ? sortByAge($people) : sortByName($people);

ob_start();
?>
<div class="demo-card">
    <h2>Асоціативний масив</h2>
    <p class="demo-subtitle">Сортування за іменем або за віком</p>

    <div class="flex-buttons" style="display: flex; gap: 10px; margin-bottom: 20px;">
        <form method="post">
            <input type="hidden" name="sort" value="name">
            <button type="submit" class="<?= $sortBy === 'name' ? 'btn-submit' : 'btn-secondary' ?>">За іменем</button>
        </form>
        <form method="post">
            <input type="hidden" name="sort" value="age">
            <button type="submit" class="<?= $sortBy === 'age' ? 'btn-submit' : 'btn-secondary' ?>">За віком</button>
        </form>
    </div>

    <div class="demo-section">
        <h3>Вхідні дані</h3>
        <div class="demo-code">$people = [
<?php foreach ($people as $name => $age): ?>
    "<?= $name ?>" => <?= $age ?>,
<?php endforeach; ?>
];</div>
    </div>

    <div class="demo-section">
        <h3>Відсортовано: <span class="demo-tag demo-tag-primary"><?= $sortBy === 'age' ? 'за віком' : 'за іменем' ?></span></h3>
        <table class="demo-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ім'я <?= $sortBy === 'name' ? '↑' : '' ?></th>
                    <th>Вік <?= $sortBy === 'age' ? '↑' : '' ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($sorted as $name => $age): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($name) ?></td>
                    <td><span class="demo-tag demo-tag-success"><?= $age ?> років</span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="demo-code"><?= $sortBy === 'age' ? 'sortByAge' : 'sortByName' ?>($people);
// <?= $sortBy === 'age' ? 'asort($people)' : 'ksort($people)' ?></div>
</div>
<?php
$content = ob_get_clean();
renderVariantLayout($content, 'Завдання 9');

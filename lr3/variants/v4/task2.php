<?php
/**
 * Завдання 2: Метод getInfo()
 *
 * Варіант: 4 метод об'єкта Athlete, що виводить значення властивостей
 */
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/Athlete.php';

// Створюємо 3 об'єкти
$athlete1 = new Athlete();
$athlete1->name = 'Дарія Білоус';
$athlete1->sport = 'Плавання';
$athlete1->rating = 1520;

$athlete2 = new Athlete();
$athlete2->name = 'Тарас Гнатюк';
$athlete2->sport = 'Легка атлетика';
$athlete2->rating = 1340;

$athlete3 = new Athlete();
$athlete3->name = 'Софія Приходько';
$athlete3->sport = 'Гімнастика';
$athlete3->rating = 1680;

$athletes = [$athlete1, $athlete2, $athlete3];
$labels = ['$athlete1', '$athlete2', '$athlete3'];

ob_start();
?>

<div class="task-header">
    <h1>Метод getInfo()</h1>
    <p>Виводить значення властивостей об'єкта</p>
</div>

<div class="code-block"><span class="code-comment">// Метод getInfo() повертає рядок з інформацією</span>
<span class="code-keyword">public function</span> <span class="code-method">getInfo</span>(): <span class="code-class">string</span>
{
    <span class="code-keyword">return</span> <span class="code-string">"Спортсмен: {$this->name}, Вид спорту: {$this->sport}, Рейтинг: {$this->rating}"</span>;
}

<span class="code-comment">// Виклик для кожного об'єкта</span>
<span class="code-variable">$athlete1</span><span class="code-arrow">-></span><span class="code-method">getInfo</span>();</div>

<div class="section-divider">
    <span class="section-divider-text">Результат виклику</span>
</div>

<div class="info-output">
    <div class="info-output-header">getInfo() — вивід для кожного об'єкта</div>
    <div class="info-output-body">
        <?php foreach ($athletes as $i => $athlete): ?>
        <div class="info-output-row">
            <span class="info-output-label"><?= $labels[$i] ?></span>
            <span class="info-output-text"><?= htmlspecialchars($athlete->getInfo()) ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="section-divider">
    <span class="section-divider-text">Картки спортсменів</span>
</div>

<div class="users-grid">
    <?php
    $avatars = ['avatar-indigo', 'avatar-green', 'avatar-amber'];
    $initials = ['Д', 'Т', 'С'];
    foreach ($athletes as $i => $athlete):
    ?>
    <div class="user-card">
        <div class="user-card-header">
            <div class="user-card-avatar <?= $avatars[$i] ?>"><?= $initials[$i] ?></div>
            <div>
                <div class="user-card-name"><?= htmlspecialchars($athlete->name) ?></div>
                <div class="user-card-label"><?= $labels[$i] ?>->getInfo()</div>
            </div>
        </div>
        <div class="user-card-body">
            <div class="user-card-field">
                <span class="user-card-field-label">name</span>
                <span class="user-card-field-value"><?= htmlspecialchars($athlete->name) ?></span>
            </div>
            <div class="user-card-field">
                <span class="user-card-field-label">sport</span>
                <span class="user-card-field-value"><?= htmlspecialchars($athlete->sport) ?></span>
            </div>
            <div class="user-card-field">
                <span class="user-card-field-label">rating</span>
                <span class="user-card-field-value"><?= $athlete->rating ?></span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php
$content = ob_get_clean();
renderVariantLayout($content, 'Завдання 2', 'task2-body');

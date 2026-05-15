<?php
/**
 * Завдання 1: Створення класів та об'єктів
 *
 * Варіант: 4 клас Athlete, створення 3 об'єктів згідно із завданням
 */
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/Athlete.php';

// Створюємо 3 об'єкти з твоїми значеннями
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

$athletes = [
    ['obj' => $athlete1, 'avatar' => 'avatar-indigo', 'initial' => 'Д'],
    ['obj' => $athlete2, 'avatar' => 'avatar-green', 'initial' => 'Т'],
    ['obj' => $athlete3, 'avatar' => 'avatar-amber', 'initial' => 'С'],
];

ob_start();
?>

<div class="task-header">
    <h1>Створення об'єктів</h1>
    <p>Клас <code>Athlete</code> з властивостями: name, sport, rating</p>
</div>

<div class="code-block"><span class="code-comment">// Створюємо об'єкт та задаємо властивості</span>
<span class="code-variable">$athlete1</span> = <span class="code-keyword">new</span> <span class="code-class">Athlete</span>();
<span class="code-variable">$athlete1</span><span class="code-arrow">-></span><span class="code-method">name</span> = <span class="code-string">'Дарія Білоус'</span>;
<span class="code-variable">$athlete1</span><span class="code-arrow">-></span><span class="code-method">sport</span> = <span class="code-string">'Плавання'</span>;
<span class="code-variable">$athlete1</span><span class="code-arrow">-></span><span class="code-method">rating</span> = <span class="code-string">1520</span>;</div>

<div class="section-divider">
    <span class="section-divider-text">3 об'єкти</span>
</div>

<div class="users-grid">
    <?php foreach ($athletes as $i => $data): ?>
    <div class="user-card">
        <div class="user-card-header">
            <div class="user-card-avatar <?= $data['avatar'] ?>"><?= $data['initial'] ?></div>
            <div>
                <div class="user-card-name"><?= htmlspecialchars($data['obj']->name) ?></div>
                <div class="user-card-label">Об'єкт #<?= $i + 1 ?></div>
            </div>
        </div>
        <div class="user-card-body">
            <div class="user-card-field">
                <span class="user-card-field-label">name</span>
                <span class="user-card-field-value"><?= htmlspecialchars($data['obj']->name) ?></span>
            </div>
            <div class="user-card-field">
                <span class="user-card-field-label">sport</span>
                <span class="user-card-field-value"><?= htmlspecialchars($data['obj']->sport) ?></span>
            </div>
            <div class="user-card-field">
                <span class="user-card-field-label">rating</span>
                <span class="user-card-field-value"><?= $data['obj']->rating ?></span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php
$content = ob_get_clean();
renderVariantLayout($content, 'Завдання 1', 'task1-body');

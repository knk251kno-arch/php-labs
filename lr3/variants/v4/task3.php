<?php
/**
 * Завдання 3: Конструктор
 *
 * Варіант: 4 конструктор задає початкові значення name, sport, rating
 */
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/Athlete.php';

// Створюємо 3 об'єкти через конструктор
$athlete1 = new Athlete('Дарія Білоус', 'Плавання', 1520);
$athlete2 = new Athlete('Тарас Гнатюк', 'Легка атлетика', 1340);
$athlete3 = new Athlete('Софія Приходько', 'Гімнастика', 1680);

$athletes = [
    ['obj' => $athlete1, 'avatar' => 'avatar-indigo', 'initial' => 'Д', 'var' => '$athlete1'],
    ['obj' => $athlete2, 'avatar' => 'avatar-green', 'initial' => 'Т', 'var' => '$athlete2'],
    ['obj' => $athlete3, 'avatar' => 'avatar-amber', 'initial' => 'С', 'var' => '$athlete3'],
];

ob_start();
?>

<div class="task-header">
    <h1>Конструктор</h1>
    <p>Початкові значення задаються одразу при створенні об'єкта</p>
</div>

<div class="code-block"><span class="code-comment">// Конструктор класу Athlete</span>
<span class="code-keyword">public function</span> <span class="code-method">__construct</span>(<span class="code-class">string</span> <span class="code-variable">$name</span>, <span class="code-class">string</span> <span class="code-variable">$sport</span>, <span class="code-class">int</span> <span class="code-variable">$rating</span>)
{
    <span class="code-variable">$this</span><span class="code-arrow">-></span><span class="code-method">name</span> = <span class="code-variable">$name</span>;
    <span class="code-variable">$this</span><span class="code-arrow">-></span><span class="code-method">sport</span> = <span class="code-variable">$sport</span>;
    <span class="code-variable">$this</span><span class="code-arrow">-></span><span class="code-method">rating</span> = <span class="code-variable">$rating</span>;
}

<span class="code-comment">// Створення через конструктор</span>
<span class="code-variable">$athlete1</span> = <span class="code-keyword">new</span> <span class="code-class">Athlete</span>(<span class="code-string">'Дарія Білоус'</span>, <span class="code-string">'Плавання'</span>, <span class="code-string">1520</span>);
$athlete2 = <span class="code-keyword">new</span> <span class="code-class">Athlete</span>(<span class="code-string">'Тарас Гнатюк'</span>, <span class="code-string">'Легка атлетика'</span>, <span class="code-string">1340</span>);
$athlete3 = <span class="code-keyword">new</span> <span class="code-class">Athlete</span>(<span class="code-string">'Софія Приходько'</span>, <span class="code-string">'Гімнастика'</span>, <span class="code-string">1680</span>);</div>

<div class="section-divider">
    <span class="section-divider-text">Об'єкти створені через...</span>
</div>

<div class="users-grid">
    <?php foreach ($athletes as $data): ?>
    <div class="user-card">
        <div class="user-card-header">
            <div class="user-card-avatar <?= $data['avatar'] ?>"><?= $data['initial'] ?></div>
            <div>
                <div class="user-card-name"><?= htmlspecialchars($data['obj']->name) ?></div>
                <div class="user-card-label"><?= $data['var'] ?> <span class="user-card-badge badge-constructor">constructor</span></div>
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

<div class="section-divider">
    <span class="section-divider-text">getInfo() для кожного</span>
</div>

<div class="info-output">
    <div class="info-output-header">Виклик getInfo() для об'єктів, створених через конструктор</div>
    <div class="info-output-body">
        <?php foreach ($athletes as $data): ?>
        <div class="info-output-row">
            <span class="info-output-label"><?= $data['var'] ?></span>
            <span class="info-output-text"><?= htmlspecialchars($data['obj']->getInfo()) ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
renderVariantLayout($content, 'Завдання 3', 'task3-body');


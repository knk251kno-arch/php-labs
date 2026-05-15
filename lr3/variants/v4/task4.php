<?php
/**
 * Завдання 4: Клонування об'єктів
 *
 * Варіант: 4 __clone() задає значення за замовчанням при копіюванні спортсмена
 */
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/Athlete.php';

// Оригінальний об'єкт (через конструктор)
$athlete3 = new Athlete('Софія Приходько', 'Гімнастика', 1680);

// Клонуємо — __clone() задає значення за замовчанням
$athlete4 = clone $athlete3;

ob_start();
?>

<div class="task-header">
    <h1>Клонування</h1>
    <p><code>clone</code> створює точну копію об'єкта. Метод <code>__clone()</code> дозволяє кастомізувати копію (наприклад, скинути рейтинг та ім'я)</p>
</div>

<div class="code-block"><span class="code-comment">// Метод __clone() — викликається автоматично при clone</span>
<span class="code-comment">// clone спочатку копіює ВСІ властивості, потім викликає __clone()</span>
<span class="code-keyword">public function</span> <span class="code-method">__clone</span>(): <span class="code-class">void</span>
{
    <span class="code-variable">$this</span><span class="code-arrow">-></span><span class="code-method">parentId</span> = <span class="code-variable">$this</span><span class="code-arrow">-></span><span class="code-method">id</span>;    <span class="code-comment">// зберігаємо id батька</span>
    <span class="code-variable">$this</span><span class="code-arrow">-></span><span class="code-method">id</span> = <span class="code-variable">self</span>::<span class="code-variable">$nextId</span>++;      <span class="code-comment">// новий id для клону</span>
    <span class="code-variable">$this</span><span class="code-arrow">-></span><span class="code-method">name</span> = <span class="code-string">'Спортсмен'</span>;        <span class="code-comment">// скидаємо ім'я</span>
    <span class="code-variable">$this</span><span class="code-arrow">-></span><span class="code-method">sport</span> = <span class="code-string">''</span>;                <span class="code-comment">// скидаємо спорт</span>
    <span class="code-variable">$this</span><span class="code-arrow">-></span><span class="code-method">rating</span> = <span class="code-string">0</span>;                <span class="code-comment">// скидаємо рейтинг</span>
}

<span class="code-comment">// Створюємо 4-й об'єкт через clone</span>
<span class="code-variable">$athlete4</span> = <span class="code-keyword">clone</span> <span class="code-variable">$athlete3</span>;</div>

<div class="section-divider">
    <span class="section-divider-text">Оригінал vs Клон</span>
</div>

<div class="comparison-wrapper">
    <div class="users-grid">
        <div class="user-card">
            <div class="user-card-header">
                <div class="user-card-avatar avatar-amber">С</div>
                <div>
                    <div class="user-card-name"><?= htmlspecialchars($athlete3->name) ?></div>
                    <div class="user-card-label">$athlete3 <span class="user-card-badge badge-constructor">original</span></div>
                </div>
            </div>
            <div class="user-card-body">
                <div class="user-card-field">
                    <span class="user-card-field-label">id</span>
                    <span class="user-card-field-value"><?= $athlete3->id ?></span>
                </div>
                <div class="user-card-field">
                    <span class="user-card-field-label">parentId</span>
                    <span class="user-card-field-value"><?= $athlete3->parentId ?? 'null' ?></span>
                </div>
                <div class="user-card-field">
                    <span class="user-card-field-label">name</span>
                    <span class="user-card-field-value"><?= htmlspecialchars($athlete3->name) ?></span>
                </div>
                <div class="user-card-field">
                    <span class="user-card-field-label">sport</span>
                    <span class="user-card-field-value"><?= htmlspecialchars($athlete3->sport) ?></span>
                </div>
                <div class="user-card-field">
                    <span class="user-card-field-label">rating</span>
                    <span class="user-card-field-value"><?= $athlete3->rating ?></span>
                </div>
            </div>
        </div>

        <div class="user-card">
            <div class="user-card-header">
                <div class="user-card-avatar avatar-rose">С</div>
                <div>
                    <div class="user-card-name"><?= htmlspecialchars($athlete4->name) ?></div>
                    <div class="user-card-label">$athlete4 <span class="user-card-badge badge-clone">clone</span></div>
                </div>
            </div>
            <div class="user-card-body">
                <div class="user-card-field">
                    <span class="user-card-field-label">id</span>
                    <span class="user-card-field-value"><?= $athlete4->id ?></span>
                </div>
                <div class="user-card-field">
                    <span class="user-card-field-label">parentId</span>
                    <span class="user-card-field-value"><?= $athlete4->parentId ?></span>
                </div>
                <div class="user-card-field">
                    <span class="user-card-field-label">name</span>
                    <span class="user-card-field-value"><?= htmlspecialchars($athlete4->name) ?></span>
                </div>
                <div class="user-card-field">
                    <span class="user-card-field-label">sport</span>
                    <span class="user-card-field-value"><?= htmlspecialchars($athlete4->sport) ?></span>
                </div>
                <div class="user-card-field">
                    <span class="user-card-field-label">rating</span>
                    <span class="user-card-field-value"><?= $athlete4->rating ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section-divider">
    <span class="section-divider-text">getInfo() порівняння</span>
</div>

<div class="info-output">
    <div class="info-output-header">Результат getInfo() для оригіналу та клону</div>
    <div class="info-output-body">
        <div class="info-output-row">
            <span class="info-output-label">$athlete3</span>
            <span class="info-output-text"><?= htmlspecialchars($athlete3->getInfo()) ?></span>
        </div>
        <div class="info-output-row">
            <span class="info-output-label">$athlete4</span>
            <span class="info-output-text"><?= htmlspecialchars($athlete4->getInfo()) ?></span>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
renderVariantLayout($content, 'Завдання 4', 'task4-body');

        
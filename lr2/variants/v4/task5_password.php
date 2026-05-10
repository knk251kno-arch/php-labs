<?php
/**
 * Завдання 5: Генератор паролів
 *
 * Варіант 4: Довжина 14, вибір найсильнішого з 3 згенерованих (0-5 балів)
 */
require_once __DIR__ . '/layout.php';

function generatePassword(int $length = 14): string
{
    $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $lower = 'abcdefghijklmnopqrstuvwxyz';
    $digits = '0123456789';
    $special = '!@#$%^&*()-_=+';
    $all = $upper . $lower . $digits . $special;

    $password = '';
    $password .= $upper[random_int(0, strlen($upper) - 1)];
    $password .= $lower[random_int(0, strlen($lower) - 1)];
    $password .= $digits[random_int(0, strlen($digits) - 1)];
    $password .= $special[random_int(0, strlen($special) - 1)];

    for ($i = 4; $i < $length; $i++) {
        $password .= $all[random_int(0, strlen($all) - 1)];
    }

    return str_shuffle($password);
}

function checkPasswordStrength(string $password): array
{
    $checks = [
        'length' => ['label' => 'Довжина >= 8 символів', 'passed' => (function_exists('mb_strlen') ? mb_strlen($password) : strlen($password)) >= 8],
        'upper' => ['label' => 'Містить велику літеру', 'passed' => (bool)preg_match('/[A-Z]/', $password)],
        'lower' => ['label' => 'Містить малу літеру', 'passed' => (bool)preg_match('/[a-z]/', $password)],
        'digit' => ['label' => 'Містить цифру', 'passed' => (bool)preg_match('/[0-9]/', $password)],
        'special' => ['label' => 'Містить спецсимвол (!@#$%^&*()-_=+)', 'passed' => (bool)preg_match('/[!@#$%^&*()\-_\=+]/', $password)],
    ];

    $score = array_reduce($checks, fn(int $acc, array $check) => $acc + ($check['passed'] ? 1 : 0), 0);

    $strength = match (true) {
        $score <= 2 => 'weak',
        $score <= 3 => 'fair',
        $score == 4 => 'good',
        default => 'strong',
    };

    $strengthLabels = [
        'weak' => 'Слабкий',
        'fair' => 'Задовільний',
        'good' => 'Добрий',
        'strong' => 'Надійний',
    ];

    return [
        'strength' => $strength,
        'strengthLabel' => $strengthLabels[$strength],
        'score' => $score,
        'total' => count($checks),
        'checks' => $checks,
    ];
}

// Обробка (варіант 4)
$action = $_POST['action'] ?? '';
$genLength = (int)($_POST['gen_length'] ?? 14);
$checkPassword = $_POST['check_password'] ?? '';

if ($genLength < 4) $genLength = 4;
if ($genLength > 128) $genLength = 128;

$generatedPasswords = [];
$bestPassword = '';
$bestStrengthResult = null;
$singleStrengthResult = null;

if ($action === 'generate') {
    // Генеруємо 3 паролі
    for ($i = 0; $i < 3; $i++) {
        $pass = generatePassword($genLength);
        $analysis = checkPasswordStrength($pass);
        $generatedPasswords[] = [
            'password' => $pass,
            'score' => $analysis['score'],
            'label' => $analysis['strengthLabel']
        ];
    }
    
    // Обираємо найкращий (з найбільшим score)
    usort($generatedPasswords, fn($a, $b) => $b['score'] <=> $a['score']);
    $bestPassword = $generatedPasswords[0]['password'];
    $bestStrengthResult = checkPasswordStrength($bestPassword);
} elseif ($action === 'check' && $checkPassword !== '') {
    $singleStrengthResult = checkPasswordStrength($checkPassword);
}

ob_start();
?>
<div class="demo-card demo-card-wide">
    <h2>Генератор паролів (Варіант 4)</h2>
    <p class="demo-subtitle">Генерація 3 паролів та вибір найсильнішого (довжина 14 за замовчуванням)</p>

    <div class="demo-grid-2">
        <!-- Генератор -->
        <div class="demo-panel">
            <h3 class="demo-panel-title-primary">Генератор (3 в 1)</h3>
            <form method="post" class="demo-form">
                <input type="hidden" name="action" value="generate">
                <div>
                    <label for="gen_length">Довжина пароля</label>
                    <input type="number" id="gen_length" name="gen_length" value="<?= $genLength ?>" min="4" max="128">
                </div>
                <button type="submit" class="btn-submit">Згенерувати 3 паролі</button>
            </form>

            <?php if (!empty($generatedPasswords)): ?>
            <div class="mt-15">
                <h3>Згенеровані варіанти:</h3>
                <table class="demo-table">
                    <thead>
                        <tr><th>Пароль</th><th>Бали</th><th>Статус</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($generatedPasswords as $index => $p): ?>
                        <tr style="<?= $index === 0 ? 'background: #f0fdf4; font-weight: bold;' : '' ?>">
                            <td class="demo-mono"><?= htmlspecialchars($p['password']) ?></td>
                            <td><?= $p['score'] ?>/5</td>
                            <td><?= htmlspecialchars($p['label']) ?> <?= $index === 0 ? '🏆' : '' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- Перевірка -->
        <div class="demo-panel">
            <h3 class="demo-panel-title-success">Ручна перевірка міцності</h3>
            <form method="post" class="demo-form">
                <input type="hidden" name="action" value="check">
                <div>
                    <label for="check_password">Пароль для перевірки</label>
                    <input type="text" id="check_password" name="check_password" value="<?= htmlspecialchars($checkPassword) ?>" placeholder="Введіть пароль">
                </div>
                <button type="submit" class="btn-submit btn-success">Перевірити</button>
            </form>
        </div>
    </div>

    <?php 
    $displayResult = $bestStrengthResult ?? $singleStrengthResult;
    $displayPassword = $bestPassword !== '' ? $bestPassword : $checkPassword;
    if ($displayResult): 
    ?>
    <div class="demo-section">
        <h3>Результат аналізу пароля: <span class="demo-tag demo-tag-<?= match($displayResult['strength']) {
            'weak' => 'error',
            'fair' => 'warning',
            'good' => 'primary',
            'strong' => 'success',
        } ?>"><?= htmlspecialchars($displayResult['strengthLabel']) ?></span></h3>

        <p>Обраний пароль: <strong class="demo-mono"><?= htmlspecialchars($displayPassword) ?></strong></p>

        <table class="demo-table mt-15">
            <thead>
                <tr><th>Критерій перевірки (0-5 балів)</th><th>Статус</th></tr>
            </thead>
            <tbody>
                <?php foreach ($displayResult['checks'] as $check): ?>
                <tr>
                    <td><?= htmlspecialchars($check['label']) ?></td>
                    <td>
                        <?php if ($check['passed']): ?>
                        <span class="demo-tag demo-tag-success">Зараховано (+1)</span>
                        <?php else: ?>
                        <span class="demo-tag demo-tag-error">Ні (0)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="demo-code">
// Загальний бал: <?= $displayResult['score'] ?> з <?= $displayResult['total'] ?> можливих.
// Оцінка складності: "<?= $displayResult['strength'] ?>"
        </div>
    </div>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
renderVariantLayout($content, 'Завдання 5');

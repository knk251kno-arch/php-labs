<?php
/**
 * Завдання 1: Форматований текст
 *
 * Вірш про зиму з форматуванням: <b>, <i>, margin-left
 */
require_once __DIR__ . '/layout.php';

ob_start();
?>
<div class="poem">
    <?php
    echo "<p style='margin-left: 20px;'>Зимовий <b>сніг</b> вкриває дахи,</p>";
    echo "<p style='margin-left: 20px;'>Мороз малює <i>дивні</i> візерунки,</p>";
    echo "<p style='margin-left: 20px;'>Діти ліплять снігову бабу,</p>";
    echo "<p style='margin-left: 20px;'>І чути радісні вигуки.</p>";
    ?>
</div>
<?php
$content = ob_get_clean();

renderVariantLayout($content, 'Завдання 1', 'task1-body');

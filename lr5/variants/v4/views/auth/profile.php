<h2>Особистий профіль клієнта: @<?= htmlspecialchars($user['login']) ?></h2>

<?php if (!empty($success)): ?>
    <div class="success-box" style="margin-bottom: 20px;"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div style="background: rgba(0,0,0,0.02); padding: 25px; border-radius: 8px; margin-top: 15px; display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
    <div>
        <h3 style="color:#e64a19; margin-bottom:15px;">Основні дані</h3>
        <p><strong>ID акаунту:</strong> <?= $user['id'] ?></p>
        <p><strong>Логін:</strong> <?= htmlspecialchars($user['login']) ?></p>
        <p><strong>E-mail:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Прізвище та ім'я:</strong> <?= htmlspecialchars($user['last_name'] . ' ' . $user['first_name']) ?></p>
        <p><strong>Стать:</strong> <?= $user['gender'] === 'ЖІН' ? 'Жіноча' : 'Чоловіча' ?></p>
    </div>
    <div>
        <h3 style="color:#e64a19; margin-bottom:15px;">Контакти та анкетні дані</h3>
        <p><strong>Телефон:</strong> <?= htmlspecialchars($user['phone'] ?: 'не вказано') ?></p>
        <p><strong>Місто:</strong> <?= htmlspecialchars($user['city'] ?: 'не вказано') ?></p>
        <p><strong>Дата народження:</strong> <?= htmlspecialchars($user['birthday'] ?: 'не вказано') ?></p>
        <p><strong>Веб-сайт:</strong> <?= $user['website'] ? '<a href="'.htmlspecialchars($user['website']).'" target="_blank">'.htmlspecialchars($user['website']).'</a>' : 'не вказано' ?></p>
        <p><strong>Про себе:</strong> <?= htmlspecialchars($user['about'] ?: 'інформація відсутня') ?></p>
        <p style="font-size:12px; color:#999; margin-top:10px;">Дата реєстрації: <?= $user['created_at'] ?></p>
    </div>
</div>

<p style="margin-top: 25px;">
    <a href="auth?action=edit" class="btn" style="text-decoration:none;">Редагувати профіль</a>
    <a href="auth?action=logout" class="btn" style="background:#555; text-decoration:none; margin-left:10px;">Вийти</a>
    <a href="auth?action=delete" style="color:#CE2939; text-decoration:none; margin-left:25px; font-weight:bold;">Видалити акаунт</a>
</p>

<h2>Реєстрація нового клієнта піцерії</h2>

<?php if (!empty($error)): ?>
    <div class="error-box"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form action="auth?action=register" method="POST" style="background: rgba(0,0,0,0.02); padding: 25px; border-radius: 6px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div>
            <h3 style="margin-bottom: 15px; color: #e64a19;">Облікові дані</h3>
            <div class="form-group">
                <label for="login">Логін *</label>
                <input type="text" name="login" id="login" class="form-control" value="<?= htmlspecialchars($u['login']) ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Пароль * (мінімум 8 знаків)</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="email">E-mail *</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($u['email']) ?>" required>
            </div>
        </div>
        
        <div>
            <h3 style="margin-bottom: 15px; color: #e64a19;">Особиста інформація</h3>
            <div class="form-group">
                <label for="first_name">Ім'я *</label>
                <input type="text" name="first_name" id="first_name" class="form-control" value="<?= htmlspecialchars($u['first_name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="last_name">Прізвище *</label>
                <input type="text" name="last_name" id="last_name" class="form-control" value="<?= htmlspecialchars($u['last_name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="text" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($u['phone']) ?>">
            </div>
        </div>
    </div>

    <h3 style="margin-bottom: 15px; color: #e64a19; margin-top: 15px;">Додаткові відомості (Рівно 12 полів)</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div>
            <div class="form-group">
                <label for="city">Місто</label>
                <input type="text" name="city" id="city" class="form-control" value="<?= htmlspecialchars($u['city']) ?>">
            </div>
            <div class="form-group">
                <label>Стать</label>
                <label style="font-weight:normal; margin-right:15px;"><input type="radio" name="gender" value="ЧОЛ" <?= $u['gender'] === 'ЧОЛ' ? 'checked' : '' ?>> Чоловіча</label>
                <label style="font-weight:normal;"><input type="radio" name="gender" value="ЖІН" <?= $u['gender'] === 'ЖІН' ? 'checked' : '' ?>> Жіноча</label>
            </div>
            <div class="form-group">
                <label for="birthday">Дата народження</label>
                <input type="date" name="birthday" id="birthday" class="form-control" value="<?= htmlspecialchars($u['birthday']) ?>" style="background:#fff;">
            </div>
        </div>
        <div>
            <div class="form-group">
                <label for="website">Персональний веб-сайт</label>
                <input type="url" name="website" id="website" class="form-control" value="<?= htmlspecialchars($u['website']) ?>" placeholder="https://example.com">
            </div>
            <div class="form-group">
                <label for="about">Про себе</label>
                <textarea name="about" id="about" class="form-control" style="height: 75px;"><?= htmlspecialchars($u['about']) ?></textarea>
            </div>
        </div>
    </div>

    <button type="submit" class="btn" style="margin-top: 15px;">Зареєструватися</button>
    <a href="auth?action=login" style="margin-left:15px; color:#555; text-decoration:none;">Маю акаунт</a>
</form>

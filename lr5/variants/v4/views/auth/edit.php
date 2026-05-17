<h2>Редагування анкетних даних</h2>

<?php if (!empty($error)): ?>
    <div class="error-box"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form action="auth?action=edit" method="POST" style="background: rgba(0,0,0,0.02); padding: 25px; border-radius: 6px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div>
            <div class="form-group">
                <label for="first_name">Ім'я *</label>
                <input type="text" name="first_name" id="first_name" class="form-control" value="<?= htmlspecialchars($u['first_name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="last_name">Прізвище *</label>
                <input type="text" name="last_name" id="last_name" class="form-control" value="<?= htmlspecialchars($u['last_name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="email">E-mail *</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($u['email']) ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="text" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($u['phone']) ?>">
            </div>
        </div>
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
            <div class="form-group">
                <label for="website">Веб-сайт</label>
                <input type="url" name="website" id="website" class="form-control" value="<?= htmlspecialchars($u['website']) ?>">
            </div>
        </div>
    </div>
    <div class="form-group">
        <label for="about">Про себе</label>
        <textarea name="about" id="about" class="form-control" style="height: 70px; max-width:100%;"><?= htmlspecialchars($u['about']) ?></textarea>
    </div>
    <button type="submit" class="btn">Оновити профіль</button>
    <a href="auth?action=profile" style="margin-left:15px; color:#555; text-decoration:none;">Скасувати</a>
</form>

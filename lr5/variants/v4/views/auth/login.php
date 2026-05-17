<h2>Вхід до особистого кабінету 🍕</h2>

<?php if (!empty($success)): ?>
    <div class="success-box" style="margin-bottom: 20px;"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="error-box"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form action="auth?action=login" method="POST" style="background: rgba(0,0,0,0.02); padding: 25px; border-radius: 6px; max-width: 450px;">
    <div class="form-group">
        <label for="login">Логін</label>
        <input type="text" name="login" id="login" class="form-control" required>
    </div>
    <div class="form-group">
        <label for="password">Пароль</label>
        <input type="password" name="password" id="password" class="form-control" required>
    </div>
    <button type="submit" class="btn">Увійти</button>
    <p style="margin-top: 15px; font-size: 14px;">Немає акаунту? <a href="auth?action=register" style="color: #ff5722;">Зареєструватися</a></p>
</form>

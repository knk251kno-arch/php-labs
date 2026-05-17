<h2>Керування персональними каталогами 📁</h2>
<p style="margin-bottom: 20px; color: #666;">Створення ізольованої файлової структури мультимедіа для клієнтів піцерії або повне видалення сховища.</p>

<?php if (!empty($error)): ?>
    <div class="error-box"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="success-box" style="margin-bottom: 20px;"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
    <!-- Форма Створення -->
    <div style="background: rgba(0,0,0,0.02); padding: 20px; border-radius: 6px; border-top: 4px solid #4A7C59;">
        <h3>Створити каталог</h3>
        <form action="folder" method="POST" style="margin-top: 15px;">
            <input type="hidden" name="action" value="create">
            <div class="form-group">
                <label for="login_c">Логін (англійською):</label>
                <input type="text" name="login" id="login_c" class="form-control" required pattern="[a-zA-Z0-9_-]+">
            </div>
            <div class="form-group">
                <label for="pass_c">Пароль:</label>
                <input type="password" name="password" id="pass_c" class="form-control" required>
            </div>
            <button type="submit" class="btn" style="background: #4A7C59;">Створити сховище</button>
        </form>
    </div>

    <!-- text Форма Видалення -->
    <div style="background: rgba(0,0,0,0.02); padding: 20px; border-radius: 6px; border-top: 4px solid #CE2939;">
        <h3>Видалити каталог</h3>
        <form action="folder" method="POST" style="margin-top: 15px;">
            <input type="hidden" name="action" value="delete">
            <div class="form-group">
                <label for="login_d">Логін:</label>
                <input type="text" name="login" id="login_d" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="pass_d">Пароль:</label>
                <input type="password" name="password" id="pass_d" class="form-control" required>
            </div>
            <button type="submit" class="btn" style="background: #CE2939;">Повністю видалити</button>
        </form>
    </div>
</div>

<div style="margin-top: 40px;">
    <h3>Існуючі директорії користувачів (`data/users/`):</h3>
    <?php if (!empty($existingUsers)): ?>
        <ul style="padding-left: 20px; margin-top: 10px;">
            <?php foreach ($existingUsers as $userFolder): ?>
                <li>📂 <strong><?= htmlspecialchars($userFolder) ?></strong> (містить підпапки /video, /music, /photo)</li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p style="color: #888; font-style: italic; margin-top: 10px;">Створених каталогів наразі немає.</p>
    <?php endif; ?>
</div>

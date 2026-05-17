<h2>Налаштування персоналізації сайту</h2>
<p style="margin-bottom: 20px; color: #666;">Зміна зовнішнього вигляду та налаштування звернення до користувача за допомогою сесій та кукі.</p>

<?php if (!empty($message)): ?>
    <div class="success-box" style="margin-bottom: 25px;">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
    <!-- Блок Сесій: Колір фону -->
    <div style="background: rgba(0,0,0,0.02); padding: 25px; border-radius: 6px; border-top: 4px solid #ff5722;">
        <h3 style="margin-bottom: 15px;">🎨 Колір фону (Сесії)</h3>
        <form action="settings" method="POST">
            <input type="hidden" name="action" value="set_color">
            
            <div class="form-group">
                <label>Оберіть оформлення:</label>
                <?php
                $colors = [
                     '#CE2939' => 'Томатний червоний (#CE2939)',
                     '#F4A460' => 'Золотиста скоринка (#F4A460)',
                     '#4A7C59' => 'Базиліковий зелений (#4A7C59)',
                      '#FFFACD' => 'Моцарела (#FFFACD)',
                      '#808000' => 'Оливковий (#808000)'
                ];

                $currentBackground = $_SESSION['bg_color'] ?? '#FFFFFF';
                foreach ($colors as $hex => $label):
                    $selected = ($currentBackground === $hex) ? 'checked' : '';
                ?>
                    <div style="margin: 8px 0; padding: 5px; border-radius: 4px; background: <?= $hex ?>; color: #333;">
                        <label style="font-weight: normal; cursor: pointer; width: 100%; display: block;">
                            <input type="radio" name="bg_color" value="<?= $hex ?>" <?= $selected ?>> <?= $label ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="submit" class="btn">Застосувати колір</button>
        </form>
    </div>

    <!-- Блок Cookie: Персональне вітання -->
    <div style="background: rgba(0,0,0,0.02); padding: 25px; border-radius: 6px; border-top: 4px solid #ff5722;">
        <h3 style="margin-bottom: 15px;">👋 Привітання (Cookie)</h3>
        <form action="settings" method="POST">
            <input type="hidden" name="action" value="set_greeting">
            
            <div class="form-group">
                <label for="user_name">Ваше Ім'я:</label>
                <input type="text" name="user_name" id="user_name" class="form-control" 
                       value="<?= htmlspecialchars($_COOKIE['user_name'] ?? '') ?>" placeholder="Введіть ім'я...">
            </div>

            <div class="form-group">
                <label>Стать:</label>
                <?php $currentGender = $_COOKIE['user_gender'] ?? 'ЧОЛ'; ?>
                <label style="font-weight: normal; margin-right: 15px; cursor: pointer;">
                    <input type="radio" name="user_gender" value="ЧОЛ" <?= ($currentGender === 'ЧОЛ') ? 'checked' : '' ?>> Чоловіча (пане)
                </label>
                <label style="font-weight: normal; cursor: pointer;">
                    <input type="radio" name="user_gender" value="ЖІН" <?= ($currentGender === 'ЖІН') ? 'checked' : '' ?>> Жіноча (пані)
                </label>
            </div>

            <button type="submit" class="btn">Зберегти у Cookie</button>
            <?php if (isset($_COOKIE['user_name'])): ?>
                <button type="submit" name="user_name" value="" class="btn" style="background: #555;">Скинути</button>
            <?php endif; ?>
        </form>
    </div>
</div>

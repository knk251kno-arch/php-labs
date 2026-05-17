<div class="success-box">
    <h2>🎉 Реєстрація успішно завершена!</h2>
    <p style="margin-top: 10px;">Дякуємо, що приєдналися до нашої піцерії.</p>
</div>

<div style="margin-top: 30px; background: rgba(0,0,0,0.02); padding: 20px; border-radius: 6px;">
    <h3 style="margin-bottom: 15px; color: #e64a19;">Ваші анкетні дані:</h3>
    <p><strong>Прізвище:</strong> <?= htmlspecialchars($user['lastname']) ?></p>
    <p><strong>Ім'я:</strong> <?= htmlspecialchars($user['firstname']) ?></p>
    <p><strong>По-батькові:</strong> <?= htmlspecialchars($user['middlename']) ?></p>
    
    <p style="margin-top: 15px;"><strong>Обрані начинки:</strong></p>
    <?php if (!empty($user['toppings'])): ?>
        <ul>
            <?php foreach ($user['toppings'] as $topping): ?>
                <li>🍕 <?= htmlspecialchars($topping) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p style="color: #888;">Ви не обрали жодної начинки.</p>
    <?php endif; ?>
</div>

<p style="margin-top: 25px;"><a href="regform" class="btn" style="text-decoration: none; display: inline-block;">Назад до форми</a></p>

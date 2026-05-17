<h2>Управління меню піцерії (CRUD) 🍕</h2>
<p style="margin-bottom: 20px; color: #666;">Повний список страв з бази даних. Ви можете додавати нові позиції, змінювати інгредієнти чи видаляти їх.</p>

<?php if (!empty($success)): ?>
    <div class="success-box" style="margin-bottom: 20px;"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<p style="margin-bottom: 20px;">
    <a href="recipe?action=create" class="btn" style="text-decoration: none; display: inline-block; background: #4A7C59;">+ Додати нову піцу</a>
</p>

<?php if (!empty($pizzas)): ?>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #222; color: #fff; text-align: left;">
                <th style="padding: 10px; border: 1px solid #ddd;">ID</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Назва</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Розмір</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Вага</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Ціна</th>
                <th style="padding: 10px; border: 1px solid #ddd; width: 35%;">Інгредієнти</th>
                <th style="padding: 10px; border: 1px solid #ddd; text-align: center;">Дії</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pizzas as $pizza): ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 10px; border: 1px solid #ddd;"><?= $pizza['id'] ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold; color: #e64a19;"><?= htmlspecialchars($pizza['name']) ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?= htmlspecialchars($pizza['size']) ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?= (int)$pizza['weight_g'] ?> г</td>
                    <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;"><?= number_format($pizza['price'], 2) ?> грн</td>
                    <td style="padding: 10px; border: 1px solid #ddd; font-size: 14px; color: #555;"><?= htmlspecialchars($pizza['ingredients']) ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                        <a href="recipe?action=edit&id=<?= $pizza['id'] ?>" style="color: #4A7C59; text-decoration: none; margin-right: 15px; font-weight: bold;">Редагувати</a>
                        <a href="recipe?action=delete&id=<?= $pizza['id'] ?>" onclick="return confirm('Ви впевнені, що хочете видалити піцу <?= htmlspecialchars($pizza['name']) ?>?');" style="color: #CE2939; text-decoration: none; font-weight: bold;">Видалити</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p style="color: #888; font-style: italic;">У базі даних наразі немає жодної піци. Спробуйте створити першу!</p>
<?php endif; ?>

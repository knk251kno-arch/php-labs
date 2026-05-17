<h2>Реєстрація постійного клієнта піцерії</h2>
<p style="margin-bottom: 20px; color: #666;">Заповніть анкету та отримуйте персональні знижки на замовлення.</p>

<?php if (!empty($errors)): ?>
    <div class="error-box">
        <strong>Помилка заповнення форми:</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="regform" method="POST" style="background: rgba(0,0,0,0.02); padding: 25px; border-radius: 6px;">
    <div class="form-group">
        <label for="lastname">Прізвище *</label>
        <input type="text" name="lastname" id="lastname" class="form-control" value="<?= htmlspecialchars($formData['lastname']) ?>">
    </div>

    <div class="form-group">
        <label for="firstname">Ім'я *</label>
        <input type="text" name="firstname" id="firstname" class="form-control" value="<?= htmlspecialchars($formData['firstname']) ?>">
    </div>

    <div class="form-group">
        <label for="middlename">По-батькові *</label>
        <input type="text" name="middlename" id="middlename" class="form-control" value="<?= htmlspecialchars($formData['middlename']) ?>">
    </div>

    <div class="form-group">
        <label>Улюблені начинки для піци (оберіть максимум 2):</label>
        <?php
        $availableToppings = ['Пепероні', 'Моцарела', 'Гриби', 'Оливки', 'Шинка', 'Ананаси', 'Руккола'];
        foreach ($availableToppings as $topping):
            $checked = in_array($topping, $formData['toppings']) ? 'checked' : '';
        ?>
            <div style="margin: 5px 0;">
                <label style="font-weight: normal; display: inline-block; cursor: pointer;">
                    <input type="checkbox" name="toppings[]" value="<?= $topping ?>" <?= $checked ?>> <?= $topping ?>
                </label>
            </div>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="btn">Зареєструватися</button>
</form>

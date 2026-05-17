<h2>Редагувати параметри піци #<?= (int)$id ?></h2>

<?php if (!empty($error)): ?>
    <div class="error-box"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form action="recipe?action=edit&id=<?= (int)$id ?>" method="POST" style="background: rgba(0,0,0,0.02); padding: 25px; border-radius: 6px;">
    <div class="form-group">
        <label for="name">Назва піци *</label>
        <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($pizza['name']) ?>" required>
    </div>
    
    <div class="form-group">
        <label for="size">Розмір піци *</label>
        <select name="size" id="size" class="form-control" style="background: #fff;" required>
            <option value="мала" <?= $pizza['size'] === 'мала' ? 'selected' : '' ?>>Мала (25см)</option>
            <option value="середня" <?= $pizza['size'] === 'середня' ? 'selected' : '' ?>>Середня (30см)</option>
            <option value="велика" <?= $pizza['size'] === 'велика' ? 'selected' : '' ?>>Велика (40см)</option>
        </select>
    </div>

    <div class="form-group">
        <label for="weight_g">Вага (в грамах) *</label>
        <input type="number" name="weight_g" id="weight_g" class="form-control" value="<?= htmlspecialchars($pizza['weight_g']) ?>" required>
    </div>

    <div class="form-group">
        <label for="price">Ціна (грн) *</label>
        <input type="text" name="price" id="price" class="form-control" value="<?= htmlspecialchars($pizza['price']) ?>" required>
    </div>

    <div class="form-group">
        <label for="ingredients">Компоненти / Інгредієнти *</label>
        <textarea name="ingredients" id="ingredients" class="form-control" style="height: 80px;" required><?= htmlspecialchars($pizza['ingredients']) ?></textarea>
    </div>

    <button type="submit" class="btn" style="background: #4A7C59;">Оновити дані</button>
    <a href="recipe" style="margin-left: 15px; color: #555; text-decoration: none;">Скасувати</a>
</form>

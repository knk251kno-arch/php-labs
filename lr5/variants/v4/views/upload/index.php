<h2>Галерея наших кулінарних шедеврів 📸</h2>
<p style="margin-bottom: 20px; color: #666;">Завантажуйте фотографії власноруч приготованих піц та переглядайте знімки інших гостей.</p>

<?php if (!empty($error)): ?>
    <div class="error-box"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="success-box" style="margin-bottom: 20px;"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<!-- Форма завантаження (обов'язково з enctype) -->
<form action="upload" method="POST" enctype="multipart/form-data" style="background: rgba(0,0,0,0.02); padding: 20px; border-radius: 6px; margin-bottom: 35px;">
    <div class="form-group">
        <label for="pizza_image">Оберіть файл зображення (JPEG, PNG, GIF, WebP до 5 МБ):</label>
        <input type="file" name="pizza_image" id="pizza_image" class="form-control" accept="image/*" required style="background: #fff;">
    </div>
    <button type="submit" class="btn">Завантажити фото</button>
</form>

<h3>Фотогалерея</h3>
<?php if (!empty($images)): ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; margin-top: 15px;">
        <?php foreach ($images as $imgSrc): ?>
            <div style="background: #fff; border: 1px solid #ddd; padding: 10px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); text-align: center;">
                <img src="<?= htmlspecialchars($imgSrc) ?>" alt="Піца" style="width: 100%; height: 160px; object-fit: cover; border-radius: 4px; display: block; margin-bottom: 5px;">
                <span style="font-size: 11px; color: #999; word-break: break-all;"><?= basename($imgSrc) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p style="color: #888; font-style: italic; margin-top: 15px;">В галереї ще немає жодного фото. Будьте першим, хто додасть зображення!</p>
<?php endif; ?>

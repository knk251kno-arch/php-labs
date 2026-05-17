<h2>Відгуки про нашу піцерію 🍕</h2>
<p style="margin-bottom: 20px; color: #666;">Залиште свій відгук про якість обслуговування чи смак нашої піци.</p>

<?php if (!empty($error)): ?>
    <div class="error-box">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<!-- Форма додавання відгуку -->
<form action="guestbook" method="POST" style="background: rgba(0,0,0,0.02); padding: 20px; border-radius: 6px; margin-bottom: 35px;">
    <div class="form-group">
        <label for="name">Ваше Ім'я:</label>
        <input type="text" name="name" id="name" class="form-control" required>
    </div>
    <div class="form-group">
        <label for="comment">Ваш відгук / коментар:</label>
        <textarea name="comment" id="comment" class="form-control" style="height: 100px; max-width: 100%;" required></textarea>
    </div>
    <button type="submit" class="btn">Надіслати відгук</button>
</form>

<h3>Архів відгуків</h3>
<?php if (!empty($comments)): ?>
    <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
        <thead>
            <tr style="background: #222; color: #fff; text-align: left;">
                <th style="padding: 10px; border: 1px solid #ddd; width: 20%;">Дата</th>
                <th style="padding: 10px; border: 1px solid #ddd; width: 25%;">Ім'я</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Коментар</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comments as $row): ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 10px; border: 1px solid #ddd; color: #666; font-size: 14px;"><?= htmlspecialchars($row['date']) ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;"><?= htmlspecialchars($row['name']) ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?= htmlspecialchars($row['comment']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p style="color: #888; font-style: italic; margin-top: 15px;">Відгуків ще немає. Будьте першим, хто залишить коментар!</p>
<?php endif; ?>

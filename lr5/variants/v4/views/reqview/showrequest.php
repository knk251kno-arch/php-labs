<h2>Аналіз HTTP-запиту</h2>
<p style="margin-bottom: 20px; color: #666;">Поточна сторінка демонструє роботу об'єкта класу <code>Request</code>, що розбирає параметри поточної сторінки.</p>

<div style="background: rgba(0,0,0,0.02); padding: 20px; border-radius: 6px; margin-bottom: 25px; border-left: 4px solid #ff5722;">
    <p><strong>Метод поточного запиту:</strong> <span style="background: #222; color: #fff; padding: 2px 8px; border-radius: 3px; font-family: monospace; font-size: 14px;"><?= $method ?></span></p>
</div>

<h3 style="margin-bottom: 10px; color: #e64a19;">Масив GET-параметрів</h3>
<div style="background: #282c34; color: #abb2bf; padding: 15px; border-radius: 6px; font-family: monospace; margin-bottom: 25px; overflow-x: auto;">
    <?php if (!empty($getParams)): ?>
        <pre><?php print_r($getParams); ?></pre>
    <?php else: ?>
        <span style="color: #5c6370; font-style: italic;">// Масив $_GET порожній. Спробуйте додати у URL щось на кшталт ?id=5&pizza=peperoni</span>
    <?php endif; ?>
</div>

<h3 style="margin-bottom: 10px; color: #e64a19;">Масив POST-параметрів</h3>
<div style="background: #282c34; color: #abb2bf; padding: 15px; border-radius: 6px; font-family: monospace; overflow-x: auto;">
    <?php if (!empty($postParams)): ?>
        <pre><?php print_r($postParams); ?></pre>
    <?php else: ?>
        <span style="color: #5c6370; font-style: italic;">// Масив $_POST порожній. Дані надходять сюди лише після відправки форм методом POST (наприклад, з форми реєстрації).</span>
    <?php endif; ?>
</div>

<div style="margin-top: 30px;">
    <h4>Тестові посилання для перевірки GET:</h4>
    <ul style="padding-left: 20px; margin-top: 10px;">
        <li><a href="reqview?promo=HOTPIZZA&discount=15" style="color: #ff5722;">Перевірити з промокодом (?promo=HOTPIZZA&discount=15)</a></li>
        <li><a href="reqview?category=drinks&sort=price_asc" style="color: #ff5722;">Перевірити фільтр напоїв (?category=drinks&sort=price_asc)</a></li>
    </ul>
</div>

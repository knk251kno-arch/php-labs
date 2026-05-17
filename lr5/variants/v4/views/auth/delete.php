<h2>⚠️ Безповоротне видалення профілю</h2>
<div class="error-box" style="margin-top:15px;">
    <strong>Увага!</strong> Ви збираєтеся повністю видалити свій обліковий запис постійного клієнта з бази даних нашої піцерії. Цю дію неможливо буде скасувати.
</div>

<form action="auth?action=delete" method="POST" style="margin-top: 20px;">
    <input type="hidden" name="confirm_delete" value="yes">
    <p style="margin-bottom:20px;">Ви впевнені, що хочете видалити свій профіль?</p>
    <button type="submit" class="btn" style="background:#CE2939;">Так, остаточно видалити акаунт</button>
    <a href="auth?action=profile" class="btn" style="background:#555; text-decoration:none; margin-left:15px; display:inline-block;">Ні, повернутися до безпеки</a>
</form>

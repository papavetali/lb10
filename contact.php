<?php require 'header.php'; ?>

<h2>Напишите нам</h2>

<div class="box">
    <form method="post" action="result.php">
        <input type="text" name="name" placeholder="Имя" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="message" placeholder="Сообщение" required></textarea>
        <button type="submit">Отправить</button>
    </form>
</div>

<?php require 'footer.php'; ?>
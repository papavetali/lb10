<?php require 'header.php'; ?>

<h2>Поиск информации</h2>

<div class="box">
    <form method="get">
        <input type="text" name="text" placeholder="Введите текст">
        <button type="submit">Найти</button>
    </form>

    <?php
    if (isset($_GET['text']) && $_GET['text'] !== '') {
        $text = htmlspecialchars($_GET['text']);
        echo "<div class='output'>Вы ввели: <strong>$text</strong></div>";
    }
    ?>
</div>

<?php require 'footer.php'; ?>
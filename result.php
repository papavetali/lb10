<?php require 'header.php'; ?>

<h2>Ваше сообщение</h2>

<div class="box">
<?php
if (!empty($_POST['name']) && 
    !empty($_POST['email']) && 
    !empty($_POST['message'])) {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    echo "<p><b>Имя:</b> $name</p>";
    echo "<p><b>Email:</b> $email</p>";
    echo "<p><b>Сообщение:</b><br>$message</p>";

} else {
    echo "<p class='error'>Форма отправлена некорректно.</p>";
}
?>
</div>

<?php require 'footer.php'; ?>
<?php
$user = new User(Cleaner::str($_POST['login'] ?? ''), $_POST['password'] ?? '');
if (Eshop::logIn($user)) {
    header('Location: /admin');
    exit;
}
?>
<h1>Неверный логин или пароль</h1>
<p><a href='/enter'>Назад</a></p>
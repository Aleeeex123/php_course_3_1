<?php
$user = new User(
    Cleaner::str($_POST['login'] ?? ''),
    $_POST['password'] ?? '',
    Cleaner::str($_POST['email'] ?? '')
);
if (!Eshop::userCheck($user) && Eshop::userAdd($user)) {
    header('Location: /admin');
    exit;
}
?>
<h1>Пользователь не создан</h1>
<p><a href='/admin/create_user'>Назад</a></p>
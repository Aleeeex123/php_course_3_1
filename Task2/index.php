<?php
session_start();

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = isset($_SESSION['captcha']) && strcasecmp(trim($_POST['code'] ?? ''), $_SESSION['captcha']) === 0;
    unset($_SESSION['captcha']);
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <title>CAPTCHA</title>
</head>

<body>
    <h1>Введите символы с картинки</h1>
    <?php if ($result === true): ?>
        <p>Корректно</p>
    <?php elseif ($result === false): ?>
        <p>Не корректно</p>
    <?php endif; ?>
    <img src="image.php" alt="CAPTCHA">
    <form method="post">
        <input type="text" name="code" autocomplete="off" autofocus>
        <input type="submit" value="Проверить">
    </form>
</body>

</html>
<?php require_once '../core/init.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создать администратора</title>
</head>
<body>
    <h1>Добавить администратора</h1>
    <p><a href="orders.php">К заказам</a> | <a href="../catalog.php">В каталог</a></p>
    <form action="save_user.php" method="post">
        <p>Логин: <input type="text" name="login" required></p>
        <p>Пароль: <input type="password" name="password" required></p>
        <p>Email: <input type="email" name="email" required></p>
        <button type="submit">Создать</button>
    </form>
</body>
</html>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход в панель администратора</title>
</head>
<body>
    <h1>Вход для администратора</h1>
    <p><a href="catalog.php">Вернуться в каталог</a></p>
    <form action="login.php" method="post">
        <p>Логин: <input type="text" name="login" required></p>
        <p>Пароль: <input type="password" name="password" required></p>
        <button type="submit">Войти</button>
    </form>
</body>
</html>
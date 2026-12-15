<?php
require_once '../core/init.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить книгу</title>
</head>
<body>
    <h1>Добавить книгу в каталог</h1>
    <p><a href="../catalog.php">Перейти в каталог</a></p>
    <form action="save_item_to_catalog.php" method="post">
        <p>Название: <input type="text" name="title" required></p>
        <p>Автор: <input type="text" name="author" required></p>
        <p>Год издания: <input type="number" name="pubyear" required></p>
        <p>Цена: <input type="number" step="0.01" name="price" required></p>
        <button type="submit">Добавить</button>
    </form>
</body>
</html>
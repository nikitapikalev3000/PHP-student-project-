<?php
require_once 'core/init.php';
$items = Eshop::getItemsFromCatalog();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог книг</title>
</head>
<body>
    <h1>Каталог книг</h1>
    <p><a href="admin/add_item_to_catalog.php">Добавить книгу (админ)</a> | <a href="basket.php">Корзина</a></p>
    
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Название</th>
            <th>Автор</th>
            <th>Год издания</th>
            <th>Цена</th>
            <th>В корзину</th>
        </tr>
        <?php foreach ($items as $book): ?>
        <tr>
            <td><?= htmlspecialchars($book->title) ?></td>
            <td><?= htmlspecialchars($book->author) ?></td>
            <td><?= (int)$book->pubyear ?></td>
            <td><?= (float)$book->price ?> руб.</td>
            <td><a href="add_item_to_basket.php?id=<?= (int)$book->id ?>">В корзину</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
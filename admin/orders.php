<?php
require_once '../core/init.php';
$orders = Eshop::getOrders();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Поступившие заказы</title>
</head>
<body>
    <h1>Поступившие заказы</h1>
    <p><a href="../catalog.php">В каталог</a> | <a href="add_item_to_catalog.php">Добавить книгу</a> | <a href="create_user.php">Добавить админа</a> | <a href="../logout.php">Выйти</a></p>
    <hr>
    <?php foreach ($orders as $order): ?>
        <h3>Заказ № <?= htmlspecialchars($order->order_id) ?> от <?= $order->created ?></h3>
        <p><strong>Заказчик:</strong> <?= htmlspecialchars($order->customer) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($order->email) ?></p>
        <p><strong>Телефон:</strong> <?= htmlspecialchars($order->phone) ?></p>
        <p><strong>Адрес:</strong> <?= htmlspecialchars($order->address) ?></p>
        
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Название</th>
                <th>Автор</th>
                <th>Цена</th>
                <th>Количество</th>
            </tr>
            <?php foreach ($order->items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['book']->title) ?></td>
                <td><?= htmlspecialchars($item['book']->author) ?></td>
                <td><?= (float)$item['book']->price ?> руб.</td>
                <td><?= (int)$item['quantity'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <hr>
    <?php endforeach; ?>
</body>
</html>
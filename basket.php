<?php
require_once 'core/init.php';
$items = Eshop::getItemsFromBasket();
$totalSum = 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина</title>
</head>
<body>
    <h1>Ваша корзина</h1>
    <p><a href="catalog.php">Вернуться в каталог</a></p>

    <?php if (empty($items)): ?>
        <p>Корзина пуста.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Название</th>
                <th>Автор</th>
                <th>Цена</th>
                <th>Кол-во</th>
                <th>Сумма</th>
                <th>Действие</th>
            </tr>
            <?php foreach ($items as $item): 
                $book = $item['book'];
                $qty = $item['quantity'];
                $sum = $book->price * $qty;
                $totalSum += $sum;
            ?>
            <tr>
                <td><?= htmlspecialchars($book->title) ?></td>
                <td><?= htmlspecialchars($book->author) ?></td>
                <td><?= (float)$book->price ?> руб.</td>
                <td><?= (int)$qty ?></td>
                <td><?= $sum ?> руб.</td>
                <td><a href="remove_item_from_basket.php?id=<?= (int)$book->id ?>">Удалить</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p><strong>Итого к оплате: <?= $totalSum ?> руб.</strong></p>

        <h2>Оформить заказ</h2>
        <form action="save_order.php" method="post">
            <p>Заказчик: <input type="text" name="customer" required></p>
            <p>Email: <input type="email" name="email" required></p>
            <p>Телефон: <input type="text" name="phone" required></p>
            <p>Адрес: <textarea name="address" required></textarea></p>
            <button type="submit">Оформить заказ</button>
        </form>
    <?php endif; ?>
</body>
</html>
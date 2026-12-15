<?php
require_once 'core/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer = trim(strip_tags($_POST['customer'] ?? ''));
    $email = trim(strip_tags($_POST['email'] ?? ''));
    $phone = trim(strip_tags($_POST['phone'] ?? ''));
    $address = trim(strip_tags($_POST['address'] ?? ''));

    $order = new Order($customer, $email, $phone, $address);
    if (Eshop::saveOrder($order)) {
        echo "Заказ успешно оформлен! <a href='catalog.php'>Вернуться в каталог</a>";
    } else {
        echo "Ошибка при сохранении заказа.";
    }
}
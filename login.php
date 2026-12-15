<?php
require_once 'core/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim(strip_tags($_POST['login'] ?? ''));
    $password = $_POST['password'] ?? '';

    $user = new User($login, $password);
    if (Eshop::logIn($user)) {
        header('Location: admin/orders.php');
        exit;
    } else {
        echo "Неверный логин или пароль! <a href='enter.php'>Попробовать снова</a>";
    }
}
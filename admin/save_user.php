<?php
require_once '../core/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim(strip_tags($_POST['login'] ?? ''));
    $password = $_POST['password'] ?? '';
    $email = trim(strip_tags($_POST['email'] ?? ''));

    $user = new User($login, $password, $email);
    if (Eshop::userAdd($user)) {
        header('Location: create_user.php');
        exit;
    } else {
        echo "Ошибка: пользователь с таким логином уже существует.";
    }
}
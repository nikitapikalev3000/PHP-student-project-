<?php
session_start();

spl_autoload_register(function ($class) {
    $file = __DIR__ . '/' . $class . '.class.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

const DB = [
    'HOST' => 'localhost',
    'USER' => 'root',
    'PASS' => '12345', 
    'NAME' => 'eshop'
];


Eshop::init(DB);
Basket::init();

if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
    if (!Eshop::isAdmin()) {
        header('Location: /enter.php');
        exit;
    }
}
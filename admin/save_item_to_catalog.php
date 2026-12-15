<?php
require_once '../core/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $title = trim(strip_tags($_POST['title'] ?? ''));
    $author = trim(strip_tags($_POST['author'] ?? ''));
    $pubyear = (int)($_POST['pubyear'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);

    
    $book = new Book($title, $author, $price, $pubyear);

    
    if (Eshop::addItemToCatalog($book)) {
        header('Location: add_item_to_catalog.php');
        exit;
    } else {
        echo "Ошибка при добавлении товара в каталог.";
    }
}
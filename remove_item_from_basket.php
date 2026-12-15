<?php
require_once 'core/init.php';

if (isset($_GET['id'])) {
    Eshop::removeItemFromBasket((int)$_GET['id']);
}
header('Location: basket.php');
exit;
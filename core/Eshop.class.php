<?php

class Eshop {
    private static $db = null;

    public static function init(array $dbConfig) {
        $dsn = "mysql:host={$dbConfig['HOST']};dbname={$dbConfig['NAME']};charset=utf8mb4";
        try {
            self::$db = new PDO($dsn, $dbConfig['USER'], $dbConfig['PASS'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die("Ошибка подключения к БД: " . $e->getMessage());
        }
    }

    public static function addItemToCatalog(Book $book): bool {
        $stmt = self::$db->prepare("CALL spAddItemToCatalog(?, ?, ?, ?)");
        return $stmt->execute([
            $book->title,
            $book->author,
            $book->price,
            $book->pubyear
        ]);
    }

    
    public static function getItemsFromCatalog(): Iterator {
        $stmt = self::$db->query("CALL spGetCatalog()");
        $rows = $stmt->fetchAll();
        $stmt->closeCursor(); 
        $books = [];
        foreach ($rows as $row) {
            $books[] = new Book(
                $row['title'],
                $row['author'],
                $row['price'],
                $row['pubyear'],
                $row['id']
            );
        }
        return new ArrayIterator($books);
    }


    public static function addItemToBasket($id) {
        Basket::add($id);
    }

    public static function removeItemFromBasket($id) {
        Basket::remove($id);
    }

    public static function getItemsFromBasket(): array {
        $basket = Basket::get();
        unset($basket['order-id']);
        if (empty($basket)) {
            return [];
        }

        $ids = implode(',', array_map('intval', array_keys($basket)));
        $stmt = self::$db->prepare("CALL spGetItemsForBasket(?)");
        $stmt->execute([$ids]);
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();

        $items = [];
        foreach ($rows as $row) {
            $book = new Book($row['title'], $row['author'], $row['price'], $row['pubyear'], $row['id']);
            $items[] = [
                'book' => $book,
                'quantity' => Basket::getQuantity($row['id'])
            ];
        }
        return $items;
    }


    public static function saveOrder(Order $order): bool {
        $orderId = Basket::getOrderId();
        $basket = Basket::get();
        unset($basket['order-id']);

        if (empty($basket)) {
            return false;
        }

        try {
            self::$db->beginTransaction();

            $stmtOrder = self::$db->prepare("CALL spSaveOrder(?, ?, ?, ?, ?)");
            $stmtOrder->execute([
                $orderId,
                $order->customer,
                $order->email,
                $order->phone,
                $order->address
            ]);
            $stmtOrder->closeCursor();

            $stmtItem = self::$db->prepare("CALL spSaveOrderedItems(?, ?, ?)");
            foreach ($basket as $itemId => $quantity) {
                $stmtItem->execute([$orderId, (int)$itemId, (int)$quantity]);
                $stmtItem->closeCursor();
            }

            self::$db->commit();
            Basket::clear();
            return true;
        } catch (Exception $e) {
            self::$db->rollBack();
            return false;
        }
    }

  
    public static function getOrders(): Iterator {
        $stmt = self::$db->query("CALL spGetOrders()");
        $ordersData = $stmt->fetchAll();
        $stmt->closeCursor();

        $orders = [];
        $stmtItems = self::$db->prepare("CALL spGetOrderedItems(?)");

        foreach ($ordersData as $row) {
            $stmtItems->execute([$row['order_id']]);
            $itemsData = $stmtItems->fetchAll();
            $stmtItems->closeCursor();

            $items = [];
            foreach ($itemsData as $itemRow) {
                $items[] = [
                    'book' => new Book($itemRow['title'], $itemRow['author'], $itemRow['price'], $itemRow['pubyear'], $itemRow['id']),
                    'quantity' => $itemRow['quantity']
                ];
            }

            $orders[] = new Order(
                $row['customer'],
                $row['email'],
                $row['phone'],
                $row['address'],
                $row['order_id'],
                $items,
                $row['id'],
                $row['created']
            );
        }
        return new ArrayIterator($orders);
    }


    public static function createHash(string $password): string {
        return password_hash($password, PASSWORD_DEFAULT);
    }


    public static function userAdd(User $user): bool {
        if (self::userCheck($user)) {
            return false;
        }
        $hash = self::createHash($user->password);
        $stmt = self::$db->prepare("CALL spSaveAdmin(?, ?, ?)");
        return $stmt->execute([$user->login, $hash, $user->email]);
    }


    public static function userCheck(User $user): bool {
        $stmt = self::$db->prepare("CALL spGetAdmin(?)");
        $stmt->execute([$user->login]);
        $row = $stmt->fetch();
        $stmt->closeCursor();
        return (bool)$row;
    }

  
    public static function userGet(User $user): ?User {
        $stmt = self::$db->prepare("CALL spGetAdmin(?)");
        $stmt->execute([$user->login]);
        $row = $stmt->fetch();
        $stmt->closeCursor();

        if ($row && password_verify($user->password, $row['password'])) {
            return new User($row['login'], $row['password'], $row['email'], $row['id'], $row['created']);
        }
        return null;
    }

    
    public static function isAdmin(): bool {
        return isset($_SESSION['admin']);
    }

    
    public static function logIn(User $user): bool {
        $foundUser = self::userGet($user);
        if ($foundUser) {
            $_SESSION['admin'] = $foundUser->login;
            return true;
        }
        return false;
    }

    
    public static function logOut() {
        unset($_SESSION['admin']);
        session_destroy();
    }

    }
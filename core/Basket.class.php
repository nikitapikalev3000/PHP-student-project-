<?php

class Basket {
    private static $basket = [];
    private const COOKIE_NAME = 'eshop';

    public static function init() {
        if (isset($_COOKIE[self::COOKIE_NAME])) {
            self::read();
        } else {
            self::create();
        }
    }

    public static function create() {
        self::$basket = ['order-id' => uniqid()];
        self::save();
    }

    public static function read() {
        $data = json_decode($_COOKIE[self::COOKIE_NAME], true);
        self::$basket = is_array($data) ? $data : ['order-id' => uniqid()];
    }

    public static function save() {
        setcookie(self::COOKIE_NAME, json_encode(self::$basket), time() + 86400 * 30, '/');
    }

    public static function add($id, $quantity = 1) {
        $id = (int)$id;
        if (isset(self::$basket[$id])) {
            self::$basket[$id] += $quantity;
        } else {
            self::$basket[$id] = $quantity;
        }
        self::save();
    }

    public static function remove($id) {
        $id = (int)$id;
        if (isset(self::$basket[$id])) {
            unset(self::$basket[$id]);
            self::save();
        }
    }

    public static function get(): array {
        return self::$basket;
    }

    public static function getOrderId(): string {
        return self::$basket['order-id'] ?? uniqid();
    }

    public static function getQuantity($id): int {
        return self::$basket[$id] ?? 0;
    }

    public static function clear() {
        self::create();
    }
}
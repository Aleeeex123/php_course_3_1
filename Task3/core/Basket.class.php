<?php
class Basket
{
    const COOKIE = 'eshop';
    const ORDER_ID = 'order-id';

    public static array $basket = [];

    public static function init(): void
    {
        if (isset($_COOKIE[self::COOKIE])) {
            self::read();
        } else {
            self::create();
        }
    }

    public static function create(): void
    {
        self::$basket = [self::ORDER_ID => bin2hex(random_bytes(8))];
        self::save();
    }

    public static function read(): void
    {
        if (is_array($_COOKIE[self::COOKIE]) && isset($_COOKIE[self::COOKIE][self::ORDER_ID])) {
            self::$basket = $_COOKIE[self::COOKIE];
        } else {
            self::create();
        }
    }

    public static function save(): void
    {
        $old = is_array($_COOKIE[self::COOKIE] ?? null) ? $_COOKIE[self::COOKIE] : [];
        foreach (array_diff_key($old, self::$basket) as $key => $value) {
            setcookie(self::COOKIE . "[$key]", '', time() - 3600, '/');
        }
        foreach (self::$basket as $key => $value) {
            setcookie(self::COOKIE . "[$key]", (string) $value, time() + 60 * 60 * 24 * 30, '/');
        }
    }

    public static function add(int $id): void
    {
        self::$basket[$id] = (self::$basket[$id] ?? 0) + 1;
    }

    public static function remove(int $id): void
    {
        unset(self::$basket[$id]);
    }
}
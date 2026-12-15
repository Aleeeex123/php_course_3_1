<?php
class Eshop
{
    private static PDO $db;

    public static function init(array $db): void
    {
        self::$db = new PDO("mysql:host={$db['HOST']};dbname={$db['NAME']};charset=utf8mb4", $db['USER'], $db['PASS'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    private static function call(string $procedure, array $params = [], ?string $class = null): array
    {
        $stmt = self::$db->query("CALL $procedure(" . implode(',', $params) . ')');
        $rows = [];
        if ($stmt->columnCount() > 0) {
            $rows = $class === null
                ? $stmt->fetchAll(PDO::FETCH_ASSOC)
                : $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, $class);
        }
        $stmt->closeCursor();
        return $rows;
    }

    public static function addItemToCatalog(Book $book): bool
    {
        try {
            self::call('spAddItemToCatalog', [
                Cleaner::str2db($book->title, self::$db),
                Cleaner::str2db($book->author, self::$db),
                (float) $book->price,
                (int) $book->pubyear,
            ]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function getItemsFromCatalog(): Iterator
    {
        return new IteratorIterator(new ArrayIterator(self::call('spGetCatalog', [], 'Book')));
    }

    public static function addItemToBasket(int $id): void
    {
        Basket::add($id);
        Basket::save();
    }

    public static function removeItemFromBasket(int $id): void
    {
        Basket::remove($id);
        Basket::save();
    }

    public static function getItemsFromBasket(): Iterator
    {
        $ids = array_keys(array_diff_key(Basket::$basket, [Basket::ORDER_ID => 0]));
        $books = [];
        if ($ids) {
            $books = self::call('spGetItemsForBasket', [Cleaner::str2quote(implode(',', array_map('intval', $ids)), self::$db)], 'Book');
        }
        foreach ($books as $book) {
            $book->quantity = (int) Basket::$basket[$book->id];
        }
        return new IteratorIterator(new ArrayIterator($books));
    }
}

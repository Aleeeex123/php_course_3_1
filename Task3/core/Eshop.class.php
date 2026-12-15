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

    public static function saveOrder(Order $order): void
    {
        $id = Cleaner::str2quote($order->id, self::$db);
        self::$db->beginTransaction();
        try {
            self::call('spSaveOrder', [
                $id,
                Cleaner::str2db($order->customer, self::$db),
                Cleaner::str2db($order->email, self::$db),
                Cleaner::str2db($order->phone, self::$db),
                Cleaner::str2db($order->address, self::$db),
            ]);
            foreach ($order->items as $item) {
                self::call('spSaveOrderedItems', [$id, (int) $item->id, (int) $item->quantity]);
            }
            self::$db->commit();
        } catch (PDOException $e) {
            self::$db->rollBack();
            throw $e;
        }
        Basket::create();
    }

    public static function getOrders(): Iterator
    {
        $orders = self::call('spGetOrders', [], 'Order');
        foreach ($orders as $order) {
            $order->items = self::call('spGetOrderedItems', [Cleaner::str2quote($order->id, self::$db)], 'Book');
        }
        return new IteratorIterator(new ArrayIterator($orders));
    }

    public static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function userAdd(User $user): bool
    {
        try {
            self::call('spSaveAdmin', [
                Cleaner::str2db($user->login, self::$db),
                Cleaner::str2quote(self::createHash($user->password), self::$db),
                Cleaner::str2db($user->email, self::$db),
            ]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function userGet(User $user): User
    {
        return self::call('spGetAdmin', [Cleaner::str2db($user->login, self::$db)], 'User')[0] ?? new User();
    }

    public static function userCheck(User $user): bool
    {
        return self::userGet($user)->login !== '';
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['admin']);
    }

    public static function logIn(User $user): bool
    {
        $stored = self::userGet($user);
        if ($stored->login === '' || !password_verify($user->password, $stored->password)) {
            return false;
        }
        $_SESSION['admin'] = $stored->login;
        return true;
    }

    public static function logOut(): void
    {
        unset($_SESSION['admin']);
    }
}


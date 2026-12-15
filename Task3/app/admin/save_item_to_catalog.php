<?php
$book = new Book(
    Cleaner::str($_POST['title'] ?? ''),
    Cleaner::str($_POST['author'] ?? ''),
    (float) Cleaner::str($_POST['price'] ?? ''),
    Cleaner::uint($_POST['pubyear'] ?? 0)
);
if (Eshop::addItemToCatalog($book)) {
    header('Location: /admin/add_item_to_catalog');
    exit;
}
?>
<h1>Ошибка при добавлении товара</h1>
<p><a href='/admin/add_item_to_catalog'>Назад</a></p>
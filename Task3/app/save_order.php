<?php
$order = new Order(
    Cleaner::str($_POST['customer'] ?? ''),
    Cleaner::str($_POST['email'] ?? ''),
    Cleaner::str($_POST['phone'] ?? ''),
    Cleaner::str($_POST['address'] ?? ''),
    Basket::$basket[Basket::ORDER_ID],
    iterator_to_array(Eshop::getItemsFromBasket(), false)
);
Eshop::saveOrder($order);
?>
<h1>Ваш заказ принят!</h1>
<p>Вернуться в <a href='/catalog'>каталог</a></p>
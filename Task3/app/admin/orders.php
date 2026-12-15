<h1>Поступившие заказы:</h1>
<a href='/admin'>Назад в админку</a>
<?php foreach (Eshop::getOrders() as $order): ?>
	<?php $n = 0;
	$sum = 0; ?>
	<hr>
	<h2>Заказ номер:
		<?= $order->id ?>
	</h2>
	<p><b>Заказчик</b>:
		<?= $order->customer ?>
	</p>
	<p><b>Email</b>:
		<?= $order->email ?>
	</p>
	<p><b>Телефон</b>:
		<?= $order->phone ?>
	</p>
	<p><b>Адрес доставки</b>:
		<?= $order->address ?>
	</p>
	<p><b>Дата размещения заказа</b>:
		<?= $order->created ?>
	</p>

	<h3>Купленные товары:</h3>
	<table>
		<tr>
			<th>N п/п</th>
			<th>Название</th>
			<th>Автор</th>
			<th>Год издания</th>
			<th>Цена, руб.</th>
			<th>Количество</th>
		</tr>
		<?php foreach ($order->items as $item): ?>
			<?php $n++;
			$sum += $item->price * $item->quantity; ?>
			<tr>
				<td>
					<?= $n ?>
				</td>
				<td>
					<?= $item->title ?>
				</td>
				<td>
					<?= $item->author ?>
				</td>
				<td>
					<?= $item->pubyear ?>
				</td>
				<td>
					<?= $item->price ?>
				</td>
				<td>
					<?= $item->quantity ?>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
	<p>Всего товаров в заказе на сумму:
		<?= $sum ?> руб.
	</p>
<?php endforeach; ?>
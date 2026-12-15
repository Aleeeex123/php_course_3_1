КТ по PHP третий курс первый семестр.

Задания:
Task1: Глухая бабушка
Task2: Капча
Task3: Книжный магазин

Окружение:
OS: Windows
PHP 8.x (расширения gd и pdo_mysql)
MySQL



Проверка:
1. Копировать репозиторий в папку с путём, состоящим только из ASCII символов, чтобы не сломать шрифт в Task2
2. Task1: "php Task1/babushka.php"
3. Task2: "php -S localhost:8000 -t Task2"
4. Task3: Импортируем в MySQL, задаём параметры бд в core/init.php, запускаем через "cd Task3 && php -S localhost:8000 index.php"
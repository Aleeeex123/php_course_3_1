CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE eshop;

CREATE TABLE IF NOT EXISTS catalog (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    pubyear SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (id)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id VARCHAR(64) NOT NULL,
    customer VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(64) NOT NULL,
    address VARCHAR(500) NOT NULL,
    created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_orders_order_id (order_id)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS ordered_items (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id VARCHAR(64) NOT NULL,
    item_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    KEY idx_ordered_items_order (order_id)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    login VARCHAR(64) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admins_login (login)
) ENGINE = InnoDB;

DELIMITER / / DROP PROCEDURE IF EXISTS spAddItemToCatalog / / CREATE PROCEDURE spAddItemToCatalog(
    IN p_title VARCHAR(255),
    IN p_author VARCHAR(255),
    IN p_price DECIMAL(10, 2),
    IN p_pubyear SMALLINT UNSIGNED
) BEGIN
INSERT INTO
    catalog (title, author, price, pubyear)
VALUES
    (p_title, p_author, p_price, p_pubyear);

END / / DROP PROCEDURE IF EXISTS spGetCatalog / / CREATE PROCEDURE spGetCatalog() BEGIN
SELECT
    id,
    title,
    author,
    price,
    pubyear
FROM
    catalog
ORDER BY
    id;

END / / DROP PROCEDURE IF EXISTS spGetItemsForBasket / / CREATE PROCEDURE spGetItemsForBasket(IN p_ids VARCHAR(4000)) BEGIN
SELECT
    id,
    title,
    author,
    price,
    pubyear
FROM
    catalog
WHERE
    FIND_IN_SET(id, p_ids) > 0
ORDER BY
    id;

END / / DROP PROCEDURE IF EXISTS spSaveOrder / / CREATE PROCEDURE spSaveOrder(
    IN p_order_id VARCHAR(64),
    IN p_customer VARCHAR(255),
    IN p_email VARCHAR(255),
    IN p_phone VARCHAR(64),
    IN p_address VARCHAR(500)
) BEGIN
INSERT INTO
    orders (order_id, customer, email, phone, address)
VALUES
    (
        p_order_id,
        p_customer,
        p_email,
        p_phone,
        p_address
    );

END / / DROP PROCEDURE IF EXISTS spSaveOrderedItems / / CREATE PROCEDURE spSaveOrderedItems(
    IN p_order_id VARCHAR(64),
    IN p_item_id INT UNSIGNED,
    IN p_quantity INT UNSIGNED
) BEGIN
INSERT INTO
    ordered_items (order_id, item_id, quantity)
VALUES
    (p_order_id, p_item_id, p_quantity);

END / / DROP PROCEDURE IF EXISTS spGetOrders / / CREATE PROCEDURE spGetOrders() BEGIN
SELECT
    order_id AS id,
    customer,
    email,
    phone,
    address,
    created
FROM
    orders
ORDER BY
    created DESC,
    id DESC;

END / / DROP PROCEDURE IF EXISTS spGetOrderedItems / / CREATE PROCEDURE spGetOrderedItems(IN p_order_id VARCHAR(64)) BEGIN
SELECT
    c.id,
    c.title,
    c.author,
    c.price,
    c.pubyear,
    oi.quantity
FROM
    ordered_items AS oi
    JOIN catalog AS c ON c.id = oi.item_id
WHERE
    oi.order_id = p_order_id
ORDER BY
    oi.id;

END / / DROP PROCEDURE IF EXISTS spSaveAdmin / / CREATE PROCEDURE spSaveAdmin(
    IN p_login VARCHAR(64),
    IN p_password VARCHAR(255),
    IN p_email VARCHAR(255)
) BEGIN
INSERT INTO
    admins (login, password, email)
VALUES
    (p_login, p_password, p_email);

END / / DROP PROCEDURE IF EXISTS spGetAdmin / / CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(64)) BEGIN
SELECT
    id,
    login,
    password,
    email,
    created
FROM
    admins
WHERE
    login = p_login
LIMIT
    1;

END / / DELIMITER;

INSERT
    IGNORE INTO admins (login, password, email)
VALUES
    (
        'admin',
        '12345678',
        'admin@example.com'
    );
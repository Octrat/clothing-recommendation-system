-- Таблица пользователей
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user'
);

-- Таблица продуктов
CREATE TABLE product (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100),
    gender VARCHAR(20),
    composition TEXT,
    size VARCHAR(10),
    price DECIMAL,
    image VARCHAR(255)
);

-- Таблица избранного
CREATE TABLE liked_products (
    id SERIAL PRIMARY KEY,
    klient_id INT REFERENCES users(id),
    product_id INT REFERENCES product(id)
);

-- Таблицы заказов
CREATE TABLE orders (
    id SERIAL PRIMARY KEY,
    user_id INT REFERENCES users(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
    id SERIAL PRIMARY KEY,
    order_id INT REFERENCES orders(id),
    product_id INT REFERENCES product(id),
    quantity INT
);
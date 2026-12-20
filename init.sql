CREATE TABLE IF NOT EXISTS users (
    iduser INT PRIMARY KEY AUTO_INCREMENT,
    fio VARCHAR(255),
    tel VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    price DECIMAL(10, 2)
);

CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    product_id INT,
    quantity INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(iduser),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

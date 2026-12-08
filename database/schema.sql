CREATE DATABASE IF NOT EXISTS coursework_mvc
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE coursework_mvc;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS news (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    body TEXT NOT NULL,
    image_path VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gallery_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    old_price DECIMAL(10, 2) NULL,
    image_path VARCHAR(255) NULL,
    category VARCHAR(120) NOT NULL DEFAULT 'Унісекс',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

SET @add_news_image = (
    SELECT IF(
        COUNT(*) = 0,
        'ALTER TABLE news ADD COLUMN image_path VARCHAR(255) NULL AFTER body',
        'SELECT 1'
    )
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'news'
      AND COLUMN_NAME = 'image_path'
);
PREPARE add_news_image_stmt FROM @add_news_image;
EXECUTE add_news_image_stmt;
DEALLOCATE PREPARE add_news_image_stmt;

SET @add_product_image = (
    SELECT IF(
        COUNT(*) = 0,
        'ALTER TABLE products ADD COLUMN image_path VARCHAR(255) NULL AFTER price',
        'SELECT 1'
    )
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'products'
      AND COLUMN_NAME = 'image_path'
);
PREPARE add_product_image_stmt FROM @add_product_image;
EXECUTE add_product_image_stmt;
DEALLOCATE PREPARE add_product_image_stmt;

SET @add_product_old_price = (
    SELECT IF(
        COUNT(*) = 0,
        'ALTER TABLE products ADD COLUMN old_price DECIMAL(10, 2) NULL AFTER price',
        'SELECT 1'
    )
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'products'
      AND COLUMN_NAME = 'old_price'
);
PREPARE add_product_old_price_stmt FROM @add_product_old_price;
EXECUTE add_product_old_price_stmt;
DEALLOCATE PREPARE add_product_old_price_stmt;

SET @add_product_category = (
    SELECT IF(
        COUNT(*) = 0,
        "ALTER TABLE products ADD COLUMN category VARCHAR(120) NOT NULL DEFAULT 'Унісекс' AFTER old_price",
        'SELECT 1'
    )
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'products'
      AND COLUMN_NAME = 'category'
);
PREPARE add_product_category_stmt FROM @add_product_category;
EXECUTE add_product_category_stmt;
DEALLOCATE PREPARE add_product_category_stmt;

CREATE TABLE IF NOT EXISTS private_conversations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_private_conversations_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS private_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    conversation_id INT UNSIGNED NOT NULL,
    sender_id INT UNSIGNED NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_private_messages_conversation
        FOREIGN KEY (conversation_id) REFERENCES private_conversations(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_private_messages_sender
        FOREIGN KEY (sender_id) REFERENCES users(id)
        ON DELETE CASCADE,
    INDEX idx_conversation_id (conversation_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NULL,
    customer_name VARCHAR(140) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    email VARCHAR(160) NULL,
    size VARCHAR(20) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    address VARCHAR(255) NOT NULL,
    comment TEXT NULL,
    status ENUM('new', 'processing', 'shipped', 'completed', 'cancelled') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO users (name, email, password_hash, role)
VALUES
    ('Адміністратор', 'admin@example.com', '$2y$10$ufQJj56vJ4nkVBF5kOadpeRnoHIxTLJPqA/gynzSa0UcCPhOcQaDa', 'admin'),
    ('Олена Користувач', 'user@example.com', '$2y$10$ufQJj56vJ4nkVBF5kOadpeRnoHIxTLJPqA/gynzSa0UcCPhOcQaDa', 'user')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    password_hash = VALUES(password_hash),
    role = VALUES(role);

INSERT INTO news (id, title, body, image_path)
VALUES
    (1, 'Весняна колекція Wearly', 'Легкі куртки, сукні, худі та кросівки вже доступні до замовлення.', 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=80'),
    (2, 'Безкоштовна доставка від 2000 грн', 'Оформлюйте замовлення онлайн, а менеджер підтвердить деталі доставки.', 'https://images.unsplash.com/photo-1521334884684-d80222895322?auto=format&fit=crop&w=900&q=80')
ON DUPLICATE KEY UPDATE title = VALUES(title), body = VALUES(body), image_path = VALUES(image_path);

INSERT INTO products (id, name, description, price, image_path, category)
VALUES
    (1, 'Жіноча джинсова куртка', 'Базова куртка oversize з щільного деніму. Розміри XS-XL.', 1890.00, 'https://images.unsplash.com/photo-1543076447-215ad9ba6923?auto=format&fit=crop&w=900&q=80', 'Жінки'),
    (2, 'Чоловічі кросівки Urban Run', 'Легкі кросівки для міста з мʼякою устілкою. Розміри 40-44.', 2490.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80', 'Чоловіки'),
    (3, 'Сукня міді з віскози', 'Повсякденна сукня з поясом, доступна у чорному та зеленому кольорі.', 1590.00, 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=900&q=80', 'Жінки'),
    (4, 'Шкіряні черевики Chelsea', 'Демісезонні черевики на еластичних вставках. Розміри 36-41.', 3190.00, 'https://images.unsplash.com/photo-1608256246200-53e635b5b65f?auto=format&fit=crop&w=900&q=80', 'Чоловіки'),
    (5, 'Худі з начосом', 'Тепле худі з кишенею-кенгуру. Склад: 80% бавовна, 20% поліестер. Ідеально для прохолодної погоди.', 1250.00, 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=900&q=80', 'Унісекс'),
    (6, 'Спортивні штани Jogger', 'Зручні штани з манжетами та еластичним поясом. Підходять для занять спортом та повсякденного носіння.', 980.00, 'https://images.unsplash.com/photo-1552664110-ad303e44066c?auto=format&fit=crop&w=900&q=80', 'Чоловіки'),
    (7, 'Біла базова футболка', 'Класична футболка прямого крою. 100% органічна бавовна, висока щільність тканини.', 450.00, 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=900&q=80', 'Чоловіки'),
    (8, 'Пальто вовняне', 'Елегантне жіноче пальто довжини міді. Склад: 70% вовна. Класичний темно-синій колір.', 4200.00, 'https://images.unsplash.com/photo-1539533377285-b9dfb0ee40ab?auto=format&fit=crop&w=900&q=80', 'Жінки'),
    (9, 'Кеди Classic White', 'Легкі текстильні кеди на гнучкій гумовій підошві. Базовий елемент будь-якого гардеробу.', 1100.00, 'https://images.unsplash.com/photo-1560769629-975ec94e6a86?auto=format&fit=crop&w=900&q=80', 'Взуття'),
    (10, 'Рюкзак міський', 'Стильний та функціональний рюкзак з відділенням для ноутбука до 15.6 дюймів. Вологостійкий матеріал.', 1450.00, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=80', 'Унісекс'),
    (11, 'Шкіряна косуха', 'Байкерська куртка з натуральної шкіри з металевою фурнітурою. Вічна класика.', 5600.00, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=900&q=80', 'Жінки'),
    (12, 'Светр грубої вʼязки', 'Затишний вовняний светр з візерунком "коси". Тепло та стильно у зимовий період.', 1850.00, 'https://images.unsplash.com/photo-1576185055363-6d7c88000911?auto=format&fit=crop&w=900&q=80', 'Жінки')
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description), price = VALUES(price), image_path = VALUES(image_path), category = VALUES(category);

INSERT INTO gallery_images (id, title, path)
VALUES
    (1, 'Wearly showroom', 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=900&q=80'),
    (2, 'Щоденні образи', 'https://images.unsplash.com/photo-1521334884684-d80222895322?auto=format&fit=crop&w=900&q=80'),
    (3, 'Взуття Wearly', 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=900&q=80')
ON DUPLICATE KEY UPDATE title = VALUES(title), path = VALUES(path);

INSERT IGNORE INTO private_conversations (user_id)
SELECT id
FROM users
WHERE email = 'user@example.com';

INSERT INTO private_messages (id, conversation_id, sender_id, message)
SELECT 1, private_conversations.id, users.id, 'Вітаю! Тут можна особисто написати консультанту Wearly.'
FROM private_conversations
INNER JOIN users ON users.email = 'admin@example.com'
INNER JOIN users AS client ON client.id = private_conversations.user_id
WHERE client.email = 'user@example.com'
LIMIT 1
ON DUPLICATE KEY UPDATE message = VALUES(message);

INSERT INTO orders (id, product_id, customer_name, phone, email, size, quantity, address, comment, status)
VALUES
    (1, 2, 'Ірина Петренко', '+380671112233', 'iryna@example.com', '39', 1, 'Київ, відділення Нової пошти 12', 'Передзвонити після 18:00', 'processing')
ON DUPLICATE KEY UPDATE
    product_id = VALUES(product_id),
    customer_name = VALUES(customer_name),
    phone = VALUES(phone),
    email = VALUES(email),
    size = VALUES(size),
    quantity = VALUES(quantity),
    address = VALUES(address),
    comment = VALUES(comment),
    status = VALUES(status);

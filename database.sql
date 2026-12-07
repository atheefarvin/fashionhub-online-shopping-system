CREATE DATABASE IF NOT EXISTS fashion_hub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fashion_hub;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 is_admin TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 category VARCHAR(50) NOT NULL,
 price DECIMAL(10,2) NOT NULL,
 image TEXT,
 description TEXT,
 stock INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 total DECIMAL(10,2) NOT NULL,
 address TEXT NOT NULL,
 payment_method VARCHAR(30) NOT NULL,
 payment_note TEXT,
 status VARCHAR(30) NOT NULL DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT NOT NULL,
 product_id INT NOT NULL,
 quantity INT NOT NULL,
 unit_price DECIMAL(10,2) NOT NULL,
 FOREIGN KEY (order_id) REFERENCES orders(id),
 FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO products (name,category,price,image,description,stock) VALUES
('Linen Summer Dress','Women',4500,'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=700&q=80','Light and comfortable everyday summer dress.',12),
('Classic White Shirt','Men',3200,'https://images.unsplash.com/photo-1603252109303-2751441dd157?auto=format&fit=crop&w=700&q=80','A clean classic shirt for casual and smart looks.',15),
('Everyday Sneakers','Shoes',5900,'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=700&q=80','Comfortable sneakers for everyday use.',8),
('Minimal Shoulder Bag','Bags',3800,'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=700&q=80','A simple bag to complete your outfit.',10),
('Casual Denim Jacket','Women',6200,'https://images.unsplash.com/photo-1543076447-215ad9ba6923?auto=format&fit=crop&w=700&q=80','A versatile denim jacket.',7),
('Leather-look Belt','Accessories',1800,'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=700&q=80','A smart finishing touch for your outfit.',20),
('Men Casual T-shirt','Men',2400,'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=700&q=80','Soft cotton casual t-shirt.',18),
('Women Handbag','Bags',5200,'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=700&q=80','A stylish everyday handbag.',6);

-- Create an administrator after registering a normal account:
-- UPDATE users SET is_admin=1 WHERE email='your-admin-email@example.com';

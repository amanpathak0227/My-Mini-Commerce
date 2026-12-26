CREATE DATABASE IF NOT EXISTS mini_commerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_commerce;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL, role ENUM('customer','admin') NOT NULL DEFAULT 'customer', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE products (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(140) NOT NULL, slug VARCHAR(160) NOT NULL UNIQUE,
 category VARCHAR(80) NOT NULL, description TEXT NOT NULL, price DECIMAL(10,2) NOT NULL,
 image_url VARCHAR(500) NOT NULL, stock INT UNSIGNED NOT NULL DEFAULT 0, active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(category), INDEX(active)
);
CREATE TABLE orders (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL, total DECIMAL(10,2) NOT NULL,
 status ENUM('Processing','Packed','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Processing',
 name VARCHAR(100) NOT NULL, email VARCHAR(190) NOT NULL, address VARCHAR(255) NOT NULL, city VARCHAR(100) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id)
);
CREATE TABLE order_items (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, order_id INT UNSIGNED NOT NULL, product_id INT UNSIGNED NULL,
 product_name VARCHAR(140) NOT NULL, price DECIMAL(10,2) NOT NULL, quantity INT UNSIGNED NOT NULL,
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE, FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL
);

INSERT INTO products (name,slug,category,description,price,image_url,stock) VALUES
('The Everyday Tote','everyday-tote','Carry','A sturdy canvas carryall with a roomy inside pocket and an easy, over-the-shoulder fit. Made for market mornings and everything after.',28,'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=900&q=85',24),
('Stoneware Morning Cup','stoneware-cup','Home','A hand-finished ceramic cup with a comfortable shape and a soft, speckled glaze. Each one has its own small variations.',22,'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=900&q=85',18),
('Field Notes, Set of Three','field-notes','Paper','Three pocket-sized notebooks with recycled paper, stitched spines and plenty of room for the things you want to remember.',14,'https://images.unsplash.com/photo-1531346878377-a5be20888e57?auto=format&fit=crop&w=900&q=85',42),
('Weekend Market Basket','market-basket','Carry','A relaxed woven basket with a reinforced base. Carries groceries, library books or whatever the day brings home.',46,'https://images.unsplash.com/photo-1591561954557-26941169b49e?auto=format&fit=crop&w=900&q=85',9),
('Linen Tea Towel','linen-towel','Home','Washed linen with a quiet stripe, sewn to get softer with every wash. A useful bit of color by the sink.',18,'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=85',31),
('Pocket Pencil Set','pencil-set','Paper','A small set of six smooth-writing graphite pencils, packed in a paper sleeve. The dependable desk-drawer kind.',9,'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=900&q=85',55),
('Soft Shape Planter','soft-planter','Home','A small ceramic home for a windowsill plant, with a drainage tray and a matte, warm-white finish.',32,'https://images.unsplash.com/photo-1485955900006-10f4d324d411?auto=format&fit=crop&w=900&q=85',12),
('Canvas Tool Roll','tool-roll','Carry','A simple roll-up organizer with five pockets and cotton ties. Keeps small tools together at home or on the go.',34,'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=900&q=85',16);

-- Make the first account an administrator by running this after registering it:
-- UPDATE users SET role='admin' WHERE email='you@example.com';

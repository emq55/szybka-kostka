CREATE DATABASE IF NOT EXISTS szybka_kostka CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE szybka_kostka;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role ENUM('client','admin') NOT NULL DEFAULT 'client',
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  address VARCHAR(255) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  category VARCHAR(60) NOT NULL DEFAULT 'Akcesoria',
  image_path VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  status ENUM('Nowe','W realizacji','Wysłane','Zakończone','Anulowane') NOT NULL DEFAULT 'Nowe',
  total_price DECIMAL(10,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(120) NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

-- Admin: email admin@szybkakostka.pl, haslo: admin123
INSERT INTO users(role, name, email, password_hash)
VALUES
('admin', 'Administrator', 'admin@szybkakostka.pl',
'$2y$10$6r2lT9wswY8pG0Jz3o1tVu5u5uI1oH0Yz2lKZJ7b8I8dYp3ZkqvG6');

INSERT INTO products(name, description, price, stock, category, image_path)
VALUES
('Zestaw kości RPG D20', 'Kolorowe kości RPG do gier fabularnych (D4-D20).', 29.99, 25, 'Kości', NULL),
('Mata do gry planszowej', 'Antypoślizgowa mata, idealna na sesje planszówek.', 49.99, 10, 'Akcesoria', NULL),
('Kostka kolekcjonerska metalowa', 'Metalowa kostka premium, świetna na prezent.', 79.90, 5, 'Kości', NULL);

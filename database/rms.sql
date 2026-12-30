
CREATE DATABASE IF NOT EXISTS rms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rms;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  address VARCHAR(255),
  role ENUM('admin','customer','chef','delivery') NOT NULL DEFAULT 'customer',
  remember_token VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token_hash VARCHAR(255) NOT NULL,
  expires_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE foods (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(100) NOT NULL UNIQUE,
  price DECIMAL(10,2) NOT NULL CHECK (price > 0),
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  is_available BOOLEAN NOT NULL DEFAULT TRUE,
  image VARCHAR(255),
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE orders (
  food VARCHAR(100),
  quantity INT NOT NULL DEFAULT 1,
  order_date DATE NOT NULL DEFAULT (CURRENT_DATE),
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  order_type ENUM('Delivery','Pickup','Dine-in') NOT NULL DEFAULT 'Delivery',
  payment_method ENUM('Cash','bKash','Nagad','Card') NOT NULL,
  status ENUM('Pending','Confirmed','Preparing','Ready','On the way','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  delivery_address VARCHAR(255),
  phone VARCHAR(20) NOT NULL,
  note TEXT,
  vat DECIMAL(10,2) NOT NULL DEFAULT 0,
  delivery_charge DECIMAL(10,2) NOT NULL DEFAULT 0,
  total DECIMAL(10,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES users(id)
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  food_id INT NOT NULL,
  quantity INT NOT NULL CHECK (quantity BETWEEN 1 AND 20),
  unit_price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (food_id) REFERENCES foods(id)
);

CREATE TABLE reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  res_date DATE NOT NULL,
  res_time TIME NOT NULL,
  guests INT NOT NULL CHECK (guests BETWEEN 1 AND 12),
  seating ENUM('Indoor','Outdoor','Family Cabin','Rooftop') NOT NULL,
  occasion SET('Birthday','Anniversary','Business Meeting'),
  note TEXT,
  status ENUM('Booked','Cancelled','Completed') NOT NULL DEFAULT 'Booked',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES users(id)
);

CREATE TABLE deliveries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  rider_id INT NOT NULL,
  area VARCHAR(50) NOT NULL,
  status ENUM('Assigned','Accepted','Picked Up','On the Way','Delivered','Rejected') NOT NULL DEFAULT 'Assigned',
  reject_reason VARCHAR(255),
  assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (rider_id) REFERENCES users(id)
);

CREATE TABLE delivery_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rider_id INT NOT NULL,
  order_id INT NOT NULL,
  area VARCHAR(50) NOT NULL,
  distance_km DECIMAL(4,1) NOT NULL CHECK (distance_km BETWEEN 0.5 AND 30),
  payment_method ENUM('Cash on Delivery','bKash','Card') NOT NULL,
  delivery_date DATE NOT NULL,
  result ENUM('Delivered','Failed','Returned') NOT NULL,
  remarks VARCHAR(255),
  FOREIGN KEY (rider_id) REFERENCES users(id),
  FOREIGN KEY (order_id) REFERENCES orders(id)
);

CREATE TABLE cash_deposits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rider_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL CHECK (amount BETWEEN 1 AND 100000),
  deposit_date DATE NOT NULL,
  note VARCHAR(255),
  FOREIGN KEY (rider_id) REFERENCES users(id)
);
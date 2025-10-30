-- schema_and_records.sql
CREATE DATABASE IF NOT EXISTS grocery_db;
USE grocery_db;

CREATE TABLE IF NOT EXISTS grocery_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL,
  price DECIMAL(8,2) NOT NULL,
  quantity INT NOT NULL DEFAULT 0,
  expiration_date DATE NULL,
  supplier VARCHAR(100) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO grocery_items (name, category, price, quantity, expiration_date, supplier)
VALUES
('Whole Wheat Bread', 'Bakery', 58.50, 20, '2025-11-05', 'BreadCo'),
('Fresh Milk 1L', 'Dairy', 86.00, 35, '2025-10-31', 'DairySuppliers Inc.'),
('Banana (per kg)', 'Produce', 74.25, 50, NULL, 'TropicalFarms'),
('Eggs (12 pcs)', 'Dairy', 120.00, 40, NULL, 'PoultryFarm Ltd'),
('Tomato (per kg)', 'Produce', 88.50, 25, '2025-11-01', 'VeggieSupply'),
('Rice 5kg', 'Grains', 320.00, 10, NULL, 'GrainHub'),
('Sugar 1kg', 'Pantry', 58.00, 15, NULL, 'SweetCo');

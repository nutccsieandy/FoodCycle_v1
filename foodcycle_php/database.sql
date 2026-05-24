CREATE DATABASE IF NOT EXISTS foodcycle_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE foodcycle_php;

DROP TABLE IF EXISTS deliveries;
DROP TABLE IF EXISTS match_requests;
DROP TABLE IF EXISTS food_items;
DROP TABLE IF EXISTS food_categories;
DROP TABLE IF EXISTS organizations;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(100) NOT NULL,
  role ENUM('admin','store','charity','volunteer') NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE organizations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  org_name VARCHAR(120) NOT NULL,
  org_type ENUM('store','charity','volunteer') NOT NULL,
  contact_name VARCHAR(80),
  phone VARCHAR(30),
  address VARCHAR(255),
  description TEXT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE food_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL
);

CREATE TABLE food_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  store_id INT NOT NULL,
  category_id INT NOT NULL,
  title VARCHAR(120) NOT NULL,
  description TEXT,
  quantity INT NOT NULL DEFAULT 1,
  weight_kg DECIMAL(10,2) NOT NULL DEFAULT 0,
  expire_at DATETIME NOT NULL,
  pickup_start DATETIME NOT NULL,
  pickup_end DATETIME NOT NULL,
  address VARCHAR(255) NOT NULL,
  storage_note VARCHAR(120),
  allergen_note VARCHAR(120),
  status ENUM('available','reserved','completed','cancelled') NOT NULL DEFAULT 'available',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (store_id) REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES food_categories(id)
);

CREATE TABLE match_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  food_id INT NOT NULL,
  charity_id INT NOT NULL,
  people_count INT NOT NULL DEFAULT 1,
  note TEXT,
  status ENUM('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (food_id) REFERENCES food_items(id) ON DELETE CASCADE,
  FOREIGN KEY (charity_id) REFERENCES users(id)
);

CREATE TABLE deliveries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  request_id INT NOT NULL,
  volunteer_id INT NULL,
  status ENUM('waiting','accepted','pickup','delivered','cancelled') NOT NULL DEFAULT 'waiting',
  pickup_time DATETIME NULL,
  delivered_time DATETIME NULL,
  note TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (request_id) REFERENCES match_requests(id) ON DELETE CASCADE,
  FOREIGN KEY (volunteer_id) REFERENCES users(id)
);

INSERT INTO users (username,password,name,role,status) VALUES
('admin','admin123','系統管理員','admin','active'),
('store','store123','暖心便當店','store','active'),
('bakery','bakery123','日光麵包坊','store','active'),
('charity','charity123','希望公益協會','charity','active'),
('volunteer','vol123','志工小隊','volunteer','active');

INSERT INTO organizations (user_id,org_name,org_type,contact_name,phone,address,description) VALUES
(2,'暖心便當店','store','林店長','04-2222-1111','台中市中區公益路 10 號','每日提供即期便當與熟食'),
(3,'日光麵包坊','store','陳店長','04-2222-2222','台中市西區民生路 88 號','麵包與點心公益分享'),
(4,'希望公益協會','charity','王社工','04-3333-1111','台中市南區學府路 20 號','弱勢家庭食物支持'),
(5,'志工小隊','volunteer','張隊長','04-4444-1111','台中市北區三民路 50 號','剩食配送志工團隊');

INSERT INTO food_categories (name) VALUES ('便當熟食'),('麵包點心'),('蔬果'),('飲品'),('冷藏食品');

INSERT INTO food_items (store_id,category_id,title,description,quantity,weight_kg,expire_at,pickup_start,pickup_end,address,storage_note,allergen_note,status) VALUES
(2,1,'今日蔬食便當','未售完便當，保存良好',12,6.00,DATE_ADD(NOW(), INTERVAL 8 HOUR),DATE_ADD(NOW(), INTERVAL 1 HOUR),DATE_ADD(NOW(), INTERVAL 4 HOUR),'台中市中區公益路 10 號','常溫，請盡快食用','含蛋','available'),
(3,2,'綜合麵包袋','吐司、餐包與甜麵包',20,4.50,DATE_ADD(NOW(), INTERVAL 1 DAY),DATE_ADD(NOW(), INTERVAL 2 HOUR),DATE_ADD(NOW(), INTERVAL 6 HOUR),'台中市西區民生路 88 號','常溫','含麩質、奶類','available');

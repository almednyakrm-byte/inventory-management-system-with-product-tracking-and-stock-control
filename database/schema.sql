CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE مخازن (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE منتجات (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10, 2) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE فواتير (
  id INT AUTO_INCREMENT,
  date DATE NOT NULL,
  total DECIMAL(10, 2) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_permissions (
  user_id INT NOT NULL,
  page_name VARCHAR(255) NOT NULL,
  PRIMARY KEY (user_id, page_name),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (page_name) REFERENCES pages(name) ON DELETE CASCADE
);

CREATE TABLE pages (
  name VARCHAR(255) NOT NULL,
  PRIMARY KEY (name)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO مخازن (name, description) VALUES
('مخزن 1', 'مخزن الأول'),
('مخزن 2', 'مخزن الثاني'),
('مخزن 3', 'مخزن الثالث');

INSERT INTO منتجات (name, description, price) VALUES
('منتج 1', 'منتج الأول', 10.99),
('منتج 2', 'منتج الثاني', 20.99),
('منتج 3', 'منتج الثالث', 30.99);

INSERT INTO فواتير (date, total) VALUES
('2022-01-01', 100.00),
('2022-01-15', 200.00),
('2022-02-01', 300.00);

INSERT INTO pages (name) VALUES
('الرئيسية'),
('تسجيل الدخول'),
('تسجيل'),
('قائمة المخازن'),
('قائمة المنتجات'),
('قائمة الفواتير'),
('إدارة المخازن'),
('إدارة المنتجات'),
('إدارة الفواتير');

INSERT INTO user_permissions (user_id, page_name) VALUES
(1, 'الرئيسية'),
(1, 'إدارة المخازن'),
(1, 'إدارة المنتجات'),
(1, 'إدارة الفواتير');
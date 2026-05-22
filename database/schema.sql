CREATE DATABASE IF NOT EXISTS techzone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techzone;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS voucher_usages, pc_build_items, pc_builds, activity_logs, notifications, settings, posts, chat_messages, chats, warranties, purchase_orders, suppliers, inventory_movements, flash_sale_items, flash_sales, product_badge_map, product_badges, service_features, product_option_values, product_option_groups, product_specifications, banners, wishlists, reviews, vouchers, payments, order_status_histories, order_details, orders, cart_items, carts, product_specs, product_images, products, brands, categories, role_permissions, permissions, users, roles;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE permissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE role_permissions (
  role_id INT NOT NULL,
  permission_id INT NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
  FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(30),
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100),
  reset_token VARCHAR(100),
  reset_expires_at DATETIME,
  avatar VARCHAR(255),
  status ENUM('active','locked') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  parent_id INT NULL,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(160) NOT NULL UNIQUE,
  icon VARCHAR(80) DEFAULT 'fa-microchip',
  image VARCHAR(255),
  display_order INT DEFAULT 0,
  status TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE brands (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(160) NOT NULL UNIQUE,
  logo VARCHAR(255),
  country VARCHAR(100),
  website VARCHAR(255),
  description TEXT,
  status TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  brand_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  sku VARCHAR(80) NOT NULL UNIQUE,
  thumbnail VARCHAR(255) DEFAULT 'products/default.svg',
  short_description VARCHAR(500),
  description TEXT,
  price DECIMAL(15,2) NOT NULL,
  sale_price DECIMAL(15,2) NULL,
  stock INT DEFAULT 0,
  sold_count INT DEFAULT 0,
  rating_avg DECIMAL(3,2) DEFAULT 5.00,
  warranty_months INT DEFAULT 12,
  color VARCHAR(80),
  cpu VARCHAR(150),
  ram VARCHAR(100),
  vga VARCHAR(150),
  storage VARCHAR(150),
  status ENUM('active','inactive') DEFAULT 'active',
  is_featured TINYINT(1) DEFAULT 0,
  is_flash_sale TINYINT(1) DEFAULT 0,
  seo_title VARCHAR(255),
  seo_description VARCHAR(500),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  deleted_at TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (brand_id) REFERENCES brands(id),
  INDEX idx_products_filter (status, category_id, brand_id, price, stock),
  INDEX idx_products_search (name, sku)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  is_primary TINYINT(1) DEFAULT 0,
  sort_order INT DEFAULT 0,
  display_order INT DEFAULT 0,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_specs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  spec_group VARCHAR(100) DEFAULT 'Thong so',
  spec_name VARCHAR(150) NOT NULL,
  spec_value VARCHAR(255) NOT NULL,
  sort_order INT DEFAULT 0,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE carts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  session_id VARCHAR(128),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cart_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cart_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  code VARCHAR(40) NOT NULL UNIQUE,
  customer_name VARCHAR(150) NOT NULL,
  customer_phone VARCHAR(30) NOT NULL,
  shipping_address VARCHAR(500) NOT NULL,
  shipping_method VARCHAR(50) DEFAULT 'standard',
  payment_method ENUM('cod','bank','vnpay','momo') DEFAULT 'cod',
  voucher_id INT NULL,
  voucher_code VARCHAR(50),
  subtotal DECIMAL(15,2) DEFAULT 0,
  discount DECIMAL(15,2) DEFAULT 0,
  shipping_fee DECIMAL(15,2) DEFAULT 0,
  grand_total DECIMAL(15,2) DEFAULT 0,
  status ENUM('pending','confirmed','packing','shipping','delivered','failed','cancelled') DEFAULT 'pending',
  payment_status ENUM('unpaid','waiting','paid','rejected','refunded') DEFAULT 'unpaid',
  note TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_details (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  product_name VARCHAR(255) NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(15,2) NOT NULL,
  total DECIMAL(15,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_status_histories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  user_id INT NULL,
  old_status VARCHAR(50),
  new_status VARCHAR(50) NOT NULL,
  note VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  method VARCHAR(50) NOT NULL,
  amount DECIMAL(15,2) NOT NULL,
  proof_image VARCHAR(255),
  status ENUM('waiting','confirmed','rejected') DEFAULT 'waiting',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE vouchers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  type ENUM('percent','fixed') NOT NULL,
  value DECIMAL(15,2) NOT NULL,
  min_order DECIMAL(15,2) DEFAULT 0,
  max_discount DECIMAL(15,2) DEFAULT 0,
  usage_limit INT DEFAULT 0,
  used_count INT DEFAULT 0,
  starts_at DATETIME,
  ends_at DATETIME,
  status TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  order_id INT NULL,
  rating TINYINT NOT NULL,
  comment TEXT,
  image VARCHAR(255),
  admin_reply TEXT,
  status ENUM('pending','approved','hidden') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE wishlists (
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, product_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE banners (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  subtitle VARCHAR(255),
  image VARCHAR(255) NOT NULL,
  link VARCHAR(255),
  position VARCHAR(80) DEFAULT 'home',
  sort_order INT DEFAULT 0,
  display_order INT DEFAULT 0,
  status TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE flash_sales (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  title VARCHAR(150),
  starts_at DATETIME NOT NULL,
  ends_at DATETIME NOT NULL,
  start_time DATETIME,
  end_time DATETIME,
  status TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE flash_sale_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  flash_sale_id INT NOT NULL,
  product_id INT NOT NULL,
  sale_price DECIMAL(15,2) NOT NULL,
  discount_percent DECIMAL(5,2) DEFAULT 0,
  quantity_limit INT DEFAULT 0,
  sale_quantity INT DEFAULT 0,
  sold_quantity INT DEFAULT 0,
  display_order INT DEFAULT 0,
  FOREIGN KEY (flash_sale_id) REFERENCES flash_sales(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE inventory_movements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  type ENUM('import','export','adjust') NOT NULL,
  quantity INT NOT NULL,
  note VARCHAR(255),
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id),
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE suppliers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  contact_name VARCHAR(150),
  phone VARCHAR(30),
  email VARCHAR(150),
  address VARCHAR(255),
  note TEXT,
  status TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE purchase_orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  supplier_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_cost DECIMAL(15,2) NOT NULL,
  total_cost DECIMAL(15,2) NOT NULL,
  status ENUM('draft','received','cancelled') DEFAULT 'draft',
  received_at DATETIME NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (supplier_id) REFERENCES suppliers(id),
  FOREIGN KEY (product_id) REFERENCES products(id),
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE warranties (
  id INT AUTO_INCREMENT PRIMARY KEY,
  warranty_code VARCHAR(80) NOT NULL UNIQUE,
  order_id INT NULL,
  product_id INT NOT NULL,
  user_id INT NULL,
  serial_number VARCHAR(120),
  starts_at DATE NOT NULL,
  ends_at DATE NOT NULL,
  status ENUM('active','expired','claimed','cancelled') DEFAULT 'active',
  note TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
  FOREIGN KEY (product_id) REFERENCES products(id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE chats (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  assigned_to INT NULL,
  status ENUM('open','closed') DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE chat_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  chat_id INT NOT NULL,
  sender_id INT NULL,
  message TEXT,
  image VARCHAR(255),
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (chat_id) REFERENCES chats(id) ON DELETE CASCADE,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  cover_image VARCHAR(255),
  excerpt VARCHAR(500),
  content TEXT,
  status ENUM('draft','published') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE settings (
  setting_key VARCHAR(120) PRIMARY KEY,
  setting_value TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(120) NOT NULL,
  target_type VARCHAR(120),
  target_id INT NULL,
  ip_address VARCHAR(45),
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(80) NOT NULL,
  title VARCHAR(180) NOT NULL,
  message VARCHAR(500),
  target_url VARCHAR(255),
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pc_builds (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  name VARCHAR(150) NOT NULL,
  total_price DECIMAL(15,2) DEFAULT 0,
  note TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pc_build_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pc_build_id INT NOT NULL,
  product_id INT NOT NULL,
  component_type ENUM('cpu','mainboard','ram','vga','ssd','psu','case','cooler','monitor') NOT NULL,
  quantity INT DEFAULT 1,
  FOREIGN KEY (pc_build_id) REFERENCES pc_builds(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_specifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  spec_name VARCHAR(150) NOT NULL,
  spec_value VARCHAR(255) NOT NULL,
  spec_icon VARCHAR(80) DEFAULT 'fa-circle-info',
  display_order INT DEFAULT 0,
  is_highlight TINYINT(1) DEFAULT 0,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_option_groups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  group_name VARCHAR(150) NOT NULL,
  display_order INT DEFAULT 0,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_option_values (
  id INT AUTO_INCREMENT PRIMARY KEY,
  group_id INT NOT NULL,
  value_name VARCHAR(150) NOT NULL,
  price_adjustment DECIMAL(15,2) DEFAULT 0,
  is_default TINYINT(1) DEFAULT 0,
  display_order INT DEFAULT 0,
  FOREIGN KEY (group_id) REFERENCES product_option_groups(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_badges (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  bg_color VARCHAR(20) DEFAULT '#EF233C',
  text_color VARCHAR(20) DEFAULT '#FFFFFF',
  icon VARCHAR(80) DEFAULT 'fa-tag',
  status TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_badge_map (
  product_id INT NOT NULL,
  badge_id INT NOT NULL,
  PRIMARY KEY (product_id, badge_id),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (badge_id) REFERENCES product_badges(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE service_features (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description VARCHAR(500),
  icon VARCHAR(80) DEFAULT 'fa-circle-check',
  display_order INT DEFAULT 0,
  status TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE voucher_usages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  voucher_id INT NOT NULL,
  user_id INT NOT NULL,
  order_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_voucher_user (voucher_id, user_id),
  FOREIGN KEY (voucher_id) REFERENCES vouchers(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (name, slug) VALUES
('Super Admin','super-admin'),('Admin','admin'),('Nhân viên kho','warehouse'),('Nhân viên bán hàng','sales'),('Nhân viên CSKH','support'),('Kế toán','accountant'),('Marketing','marketing'),('Khách hàng','customer');

INSERT INTO permissions (name, slug) VALUES
('Xem dashboard','dashboard.view'),
('Xem sản phẩm','products.view'),
('Thêm sản phẩm','products.create'),
('Sửa sản phẩm','products.update'),
('Xóa sản phẩm','products.delete'),
('Quản lý đơn hàng','orders.manage'),
('Quản lý tồn kho','inventory.manage'),
('Quản lý khách hàng','customers.manage'),
('Quản lý voucher','vouchers.manage'),
('Quản lý blog','blog.manage'),
('Chat CSKH','chat.manage'),
('Quản lý đánh giá','reviews.manage'),
('Quản lý nhà cung cấp','suppliers.manage'),
('Quản lý bảo hành','warranty.manage'),
('Xem báo cáo','reports.view'),
('Quản lý cấu hình','settings.manage');

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p
WHERE r.slug IN ('super-admin','admin');

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p
WHERE r.slug='warehouse' AND p.slug IN ('dashboard.view','products.view','inventory.manage','suppliers.manage','warranty.manage');

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p
WHERE r.slug='sales' AND p.slug IN ('dashboard.view','products.view','orders.manage','customers.manage','vouchers.manage');

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p
WHERE r.slug='support' AND p.slug IN ('dashboard.view','orders.manage','customers.manage','chat.manage','reviews.manage','warranty.manage');

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p
WHERE r.slug='accountant' AND p.slug IN ('dashboard.view','orders.manage','reports.view');

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p
WHERE r.slug='marketing' AND p.slug IN ('dashboard.view','products.view','vouchers.manage','blog.manage','reports.view');

INSERT INTO users (role_id, name, email, phone, password) VALUES
((SELECT id FROM roles WHERE slug='admin'), 'Admin TechZone', 'admin@techzone.local', '0900000000', '$2y$10$ftMwgMbVroFr5TyM49OoeOXfrur0ndzWbCvGCYxOA4/Su63D0iaAy');

INSERT INTO categories (name, slug, icon) VALUES
('Laptop','laptop','fa-laptop'),('PC Gaming','pc-gaming','fa-computer'),('Linh kiện máy tính','linh-kien-may-tinh','fa-microchip'),('Card màn hình','card-man-hinh','fa-fan'),('CPU','cpu','fa-microchip'),('RAM','ram','fa-memory'),('Mainboard','mainboard','fa-server'),('SSD/HDD','ssd-hdd','fa-hard-drive'),('Màn hình','man-hinh','fa-display'),('Bàn phím cơ','ban-phim-co','fa-keyboard'),('Chuột gaming','chuot-gaming','fa-computer-mouse'),('Tai nghe','tai-nghe','fa-headphones'),('Điện thoại','dien-thoai','fa-mobile-screen'),('Tablet','tablet','fa-tablet-screen-button'),('Smartwatch','smartwatch','fa-clock'),('Phụ kiện công nghệ','phu-kien-cong-nghe','fa-plug'),('Thiết bị mạng','thiet-bi-mang','fa-wifi'),('Smart Home','smart-home','fa-house-signal');

INSERT INTO brands (name, slug, country, website) VALUES
('ASUS','asus','Taiwan','https://asus.com'),('MSI','msi','Taiwan','https://msi.com'),('Apple','apple','USA','https://apple.com'),('Samsung','samsung','Korea','https://samsung.com'),('Logitech','logitech','Switzerland','https://logitech.com'),('Intel','intel','USA','https://intel.com'),('AMD','amd','USA','https://amd.com'),('NVIDIA','nvidia','USA','https://nvidia.com');

INSERT INTO products (category_id, brand_id, name, slug, sku, short_description, description, price, sale_price, stock, sold_count, rating_avg, warranty_months, cpu, ram, vga, storage, is_featured, is_flash_sale) VALUES
((SELECT id FROM categories WHERE slug='laptop'),(SELECT id FROM brands WHERE slug='asus'),'ASUS ROG Strix G16 RTX 4060','asus-rog-strix-g16-rtx-4060','TZ-LT-001','Laptop gaming man hinh 165Hz, CPU Intel Core i7, RTX 4060.','Phu hop gaming, do hoa, streaming va lap trinh hieu nang cao.',32990000,29990000,12,36,4.8,24,'Intel Core i7','16GB DDR5','RTX 4060','1TB NVMe',1,1),
((SELECT id FROM categories WHERE slug='pc-gaming'),(SELECT id FROM brands WHERE slug='msi'),'PC Gaming Ryzen 7 RTX 4070 Super','pc-gaming-ryzen-7-rtx-4070-super','TZ-PC-001','Bo PC gaming high-end, san sang 2K/4K.','Cau hinh can bang giua hieu nang, nhiet do va kha nang nang cap.',38990000,35990000,6,22,4.9,36,'Ryzen 7 7800X3D','32GB DDR5','RTX 4070 Super','1TB NVMe',1,1),
((SELECT id FROM categories WHERE slug='card-man-hinh'),(SELECT id FROM brands WHERE slug='nvidia'),'NVIDIA GeForce RTX 4070 Super 12GB','nvidia-rtx-4070-super-12gb','TZ-VGA-4070S','VGA manh cho gaming 2K va AI workload.','Ho tro DLSS 3, ray tracing va encoder AV1.',18990000,17490000,9,44,4.9,36,NULL,NULL,'RTX 4070 Super',NULL,1,1),
((SELECT id FROM categories WHERE slug='cpu'),(SELECT id FROM brands WHERE slug='amd'),'AMD Ryzen 7 7800X3D','amd-ryzen-7-7800x3d','TZ-CPU-7800X3D','CPU gaming hang dau voi 3D V-Cache.','Lua chon noi bat cho PC gaming FPS cao.',10990000,9990000,15,58,4.9,36,'Ryzen 7 7800X3D',NULL,NULL,NULL,1,0),
((SELECT id FROM categories WHERE slug='ban-phim-co'),(SELECT id FROM brands WHERE slug='logitech'),'Logitech G Pro X TKL Lightspeed','logitech-g-pro-x-tkl-lightspeed','TZ-KB-001','Ban phim co wireless TKL cho eSports.','Ket noi Lightspeed, switch tactile, RGB tuy bien.',4490000,3990000,20,70,4.7,24,NULL,NULL,NULL,NULL,1,0),
((SELECT id FROM categories WHERE slug='dien-thoai'),(SELECT id FROM brands WHERE slug='apple'),'iPhone 15 Pro 256GB','iphone-15-pro-256gb','TZ-PH-015P','Dien thoai cao cap chip A17 Pro, khung titanium.','Camera pro, USB-C, hieu nang cao cho cong viec va giai tri.',28990000,27490000,8,31,4.8,12,NULL,'8GB',NULL,'256GB',1,0),
((SELECT id FROM categories WHERE slug='man-hinh'),(SELECT id FROM brands WHERE slug='samsung'),'Samsung Odyssey G5 27 inch 165Hz','samsung-odyssey-g5-27-165hz','TZ-MN-G5','Man hinh gaming cong QHD 165Hz.','Phu hop PC gaming, do hoa va da nhiem.',6990000,6290000,18,53,4.6,24,NULL,NULL,NULL,NULL,0,1),
((SELECT id FROM categories WHERE slug='ssd-hdd'),(SELECT id FROM brands WHERE slug='samsung'),'Samsung 990 EVO 1TB NVMe','samsung-990-evo-1tb','TZ-SSD-990EVO','SSD NVMe toc do cao, tiet kiem dien.','Nang cap toc do khoi dong, load game va xu ly du lieu.',2790000,2390000,30,96,4.7,60,NULL,NULL,NULL,'1TB NVMe',0,1);

INSERT INTO product_images (product_id, image_path, is_primary, sort_order)
SELECT id, 'products/default.svg', 1, 1 FROM products;

INSERT INTO product_specs (product_id, spec_group, spec_name, spec_value, sort_order)
SELECT id, 'Bảo hành', 'Thời gian bảo hành', CONCAT(warranty_months, ' tháng'), 1 FROM products;

INSERT INTO orders (user_id, code, customer_name, customer_phone, shipping_address, payment_method, subtotal, shipping_fee, grand_total, status, payment_status)
VALUES (NULL,'TZ-DEMO-001','Nguyen Van A','0912345678','Quan 1, TP.HCM','cod',29990000,30000,30020000,'pending','unpaid'),
(NULL,'TZ-DEMO-002','Tran Thi B','0987654321','Cau Giay, Ha Noi','bank',9990000,30000,10020000,'delivered','paid');

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name','TechZone'),('support_email','support@techzone.local'),('bank_info','TechZone Bank - 0123456789');

INSERT INTO vouchers (code, type, value, min_order, max_discount, usage_limit, starts_at, ends_at, status)
VALUES ('TECHZONE10','percent',10,5000000,2000000,100,NOW(),DATE_ADD(NOW(), INTERVAL 90 DAY),1),
('GEAR500K','fixed',500000,15000000,0,50,NOW(),DATE_ADD(NOW(), INTERVAL 60 DAY),1);

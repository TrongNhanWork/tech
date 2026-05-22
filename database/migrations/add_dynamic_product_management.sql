USE techzone;

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE categories
  ADD COLUMN IF NOT EXISTS image VARCHAR(255) NULL AFTER icon,
  ADD COLUMN IF NOT EXISTS display_order INT DEFAULT 0 AFTER image,
  ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

ALTER TABLE product_images
  ADD COLUMN IF NOT EXISTS display_order INT DEFAULT 0 AFTER sort_order,
  ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER display_order;

UPDATE product_images SET display_order = sort_order WHERE display_order = 0 AND sort_order IS NOT NULL;

CREATE TABLE IF NOT EXISTS product_specifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  spec_name VARCHAR(150) NOT NULL,
  spec_value VARCHAR(255) NOT NULL,
  spec_icon VARCHAR(80) NULL,
  display_order INT DEFAULT 0,
  is_highlight TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  INDEX idx_product_specifications_product (product_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO product_specifications (product_id, spec_name, spec_value, spec_icon, display_order, is_highlight)
SELECT ps.product_id, ps.spec_name, ps.spec_value, 'fa-circle-info', ps.sort_order, 0
FROM product_specs ps
WHERE NOT EXISTS (
  SELECT 1 FROM product_specifications x
  WHERE x.product_id = ps.product_id AND x.spec_name = ps.spec_name AND x.spec_value = ps.spec_value
);

CREATE TABLE IF NOT EXISTS product_option_groups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  group_name VARCHAR(150) NOT NULL,
  display_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  INDEX idx_product_option_groups_product (product_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_option_values (
  id INT AUTO_INCREMENT PRIMARY KEY,
  group_id INT NOT NULL,
  value_name VARCHAR(150) NOT NULL,
  price_adjustment DECIMAL(15,2) DEFAULT 0,
  is_default TINYINT(1) DEFAULT 0,
  display_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (group_id) REFERENCES product_option_groups(id) ON DELETE CASCADE,
  INDEX idx_product_option_values_group (group_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_badges (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  bg_color VARCHAR(20) DEFAULT '#EF233C',
  text_color VARCHAR(20) DEFAULT '#FFFFFF',
  icon VARCHAR(80) NULL,
  status TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_badge_map (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  badge_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_product_badge (product_id, badge_id),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (badge_id) REFERENCES product_badges(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE banners
  ADD COLUMN IF NOT EXISTS subtitle VARCHAR(255) NULL AFTER title,
  ADD COLUMN IF NOT EXISTS display_order INT DEFAULT 0 AFTER sort_order,
  ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER status,
  ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

UPDATE banners SET display_order = sort_order WHERE display_order = 0 AND sort_order IS NOT NULL;

ALTER TABLE flash_sales
  ADD COLUMN IF NOT EXISTS title VARCHAR(150) NULL AFTER name,
  ADD COLUMN IF NOT EXISTS start_time DATETIME NULL AFTER title,
  ADD COLUMN IF NOT EXISTS end_time DATETIME NULL AFTER start_time,
  ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER status,
  ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

UPDATE flash_sales SET title = COALESCE(title, name), start_time = COALESCE(start_time, starts_at), end_time = COALESCE(end_time, ends_at);

ALTER TABLE flash_sale_items
  ADD COLUMN IF NOT EXISTS discount_percent DECIMAL(5,2) DEFAULT 0 AFTER sale_price,
  ADD COLUMN IF NOT EXISTS sale_quantity INT DEFAULT 0 AFTER discount_percent,
  ADD COLUMN IF NOT EXISTS display_order INT DEFAULT 0 AFTER sold_quantity,
  ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER display_order;

UPDATE flash_sale_items SET sale_quantity = quantity_limit WHERE sale_quantity = 0 AND quantity_limit IS NOT NULL;

CREATE TABLE IF NOT EXISTS service_features (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description VARCHAR(255) NULL,
  icon VARCHAR(80) DEFAULT 'fa-circle-check',
  display_order INT DEFAULT 0,
  status TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

UPDATE categories SET display_order = 10 WHERE slug = 'laptop';
UPDATE categories SET display_order = 20 WHERE slug = 'pc-gaming';
UPDATE categories SET display_order = 30 WHERE slug = 'man-hinh';
UPDATE categories SET display_order = 40 WHERE slug = 'linh-kien-may-tinh';
UPDATE categories SET display_order = 50 WHERE slug = 'phu-kien-cong-nghe';
UPDATE categories SET image = 'landing_hero.png' WHERE slug = 'laptop' AND (image IS NULL OR image = '');
UPDATE categories SET image = 'landing_monitor.png' WHERE slug IN ('pc-gaming','man-hinh') AND (image IS NULL OR image = '');
UPDATE categories SET image = 'landing_keyboard.png' WHERE slug = 'linh-kien-may-tinh' AND (image IS NULL OR image = '');
UPDATE categories SET image = 'landing_headset.png' WHERE slug = 'phu-kien-cong-nghe' AND (image IS NULL OR image = '');

UPDATE categories child
JOIN categories parent ON parent.slug = 'linh-kien-may-tinh'
SET child.parent_id = parent.id
WHERE child.slug IN ('card-man-hinh','cpu','ram','mainboard','ssd-hdd');

UPDATE categories child
JOIN categories parent ON parent.slug = 'phu-kien-cong-nghe'
SET child.parent_id = parent.id
WHERE child.slug IN ('ban-phim-co','chuot-gaming','tai-nghe');

INSERT IGNORE INTO categories (parent_id, name, slug, icon, image, display_order, status)
SELECT id, 'Laptop Gaming', 'laptop-gaming', 'fa-laptop', 'landing_hero.png', 11, 1 FROM categories WHERE slug = 'laptop';
INSERT IGNORE INTO categories (parent_id, name, slug, icon, image, display_order, status)
SELECT id, 'Laptop Văn phòng', 'laptop-van-phong', 'fa-laptop', 'landing_hero.png', 12, 1 FROM categories WHERE slug = 'laptop';
INSERT IGNORE INTO categories (parent_id, name, slug, icon, image, display_order, status)
SELECT id, 'Màn hình Gaming', 'man-hinh-gaming', 'fa-display', 'landing_monitor.png', 31, 1 FROM categories WHERE slug = 'man-hinh';
INSERT IGNORE INTO categories (parent_id, name, slug, icon, image, display_order, status)
SELECT id, 'Màn hình Đồ họa', 'man-hinh-do-hoa', 'fa-display', 'landing_monitor.png', 32, 1 FROM categories WHERE slug = 'man-hinh';

INSERT INTO product_badges (name, bg_color, text_color, icon, status)
SELECT 'HOT', '#F59E0B', '#FFFFFF', 'fa-fire', 1
WHERE NOT EXISTS (SELECT 1 FROM product_badges WHERE name = 'HOT');
INSERT INTO product_badges (name, bg_color, text_color, icon, status)
SELECT 'NEW', '#2563EB', '#FFFFFF', 'fa-sparkles', 1
WHERE NOT EXISTS (SELECT 1 FROM product_badges WHERE name = 'NEW');
INSERT INTO product_badges (name, bg_color, text_color, icon, status)
SELECT 'Official Store', '#0F172A', '#FFFFFF', 'fa-shield-halved', 1
WHERE NOT EXISTS (SELECT 1 FROM product_badges WHERE name = 'Official Store');

INSERT IGNORE INTO product_badge_map (product_id, badge_id)
SELECT p.id, b.id FROM products p JOIN product_badges b ON b.name = 'HOT'
WHERE p.is_featured = 1;

INSERT IGNORE INTO product_badge_map (product_id, badge_id)
SELECT p.id, b.id FROM products p JOIN product_badges b ON b.name = 'Official Store'
WHERE p.slug = 'samsung-odyssey-g5-27-165hz';

INSERT INTO service_features (title, description, icon, display_order, status)
SELECT 'Chính hãng 100%', 'Cam kết hàng chính hãng', 'fa-shield-halved', 10, 1
WHERE NOT EXISTS (SELECT 1 FROM service_features WHERE title = 'Chính hãng 100%');
INSERT INTO service_features (title, description, icon, display_order, status)
SELECT 'Giao hàng nhanh', 'Toàn quốc, siêu tốc', 'fa-truck-fast', 20, 1
WHERE NOT EXISTS (SELECT 1 FROM service_features WHERE title = 'Giao hàng nhanh');
INSERT INTO service_features (title, description, icon, display_order, status)
SELECT 'Đổi trả dễ dàng', 'Trong 7 ngày', 'fa-rotate-left', 30, 1
WHERE NOT EXISTS (SELECT 1 FROM service_features WHERE title = 'Đổi trả dễ dàng');
INSERT INTO service_features (title, description, icon, display_order, status)
SELECT 'Hỗ trợ kỹ thuật 24/7', 'Tận tâm, chuyên nghiệp', 'fa-headset', 40, 1
WHERE NOT EXISTS (SELECT 1 FROM service_features WHERE title = 'Hỗ trợ kỹ thuật 24/7');
INSERT INTO service_features (title, description, icon, display_order, status)
SELECT 'Trả góp 0%', 'Lãi suất, thủ tục nhanh', 'fa-credit-card', 50, 1
WHERE NOT EXISTS (SELECT 1 FROM service_features WHERE title = 'Trả góp 0%');

INSERT INTO banners (title, subtitle, image, link, position, sort_order, display_order, status)
SELECT 'Nâng cấp trải nghiệm game đỉnh cao', 'Hiệu năng mạnh mẽ, hình ảnh sắc nét và linh kiện chính hãng.', 'landing_hero.png', 'products', 'home_hero_main', 10, 10, 1
WHERE NOT EXISTS (SELECT 1 FROM banners WHERE position = 'home_hero_main');
INSERT INTO banners (title, subtitle, image, link, position, sort_order, display_order, status)
SELECT 'Laptop mới 2026', 'Hiệu năng vượt trội', 'landing_hero.png', 'products?category=laptop', 'home_hero_side', 10, 10, 1
WHERE NOT EXISTS (SELECT 1 FROM banners WHERE position = 'home_hero_side' AND title = 'Laptop mới 2026');
INSERT INTO banners (title, subtitle, image, link, position, sort_order, display_order, status)
SELECT 'PC Gaming', 'Sẵn sàng chiến mọi game', 'landing_monitor.png', 'products?category=pc-gaming', 'home_hero_side', 20, 20, 1
WHERE NOT EXISTS (SELECT 1 FROM banners WHERE position = 'home_hero_side' AND title = 'PC Gaming');
INSERT INTO banners (title, subtitle, image, link, position, sort_order, display_order, status)
SELECT 'Voucher giảm giá', 'Giảm đến 2.000.000đ', 'landing_keyboard.png', 'products?sale=1', 'home_hero_side', 30, 30, 1
WHERE NOT EXISTS (SELECT 1 FROM banners WHERE position = 'home_hero_side' AND title = 'Voucher giảm giá');
INSERT INTO banners (title, subtitle, image, link, position, sort_order, display_order, status)
SELECT 'Build PC Gaming', 'Tự chọn linh kiện, kiểm tra tương thích, thêm toàn bộ vào giỏ', 'landing_monitor.png', 'build-pc', 'home_middle', 10, 10, 1
WHERE NOT EXISTS (SELECT 1 FROM banners WHERE position = 'home_middle');

INSERT INTO flash_sales (name, title, starts_at, ends_at, start_time, end_time, status)
SELECT 'Flash Sale TechZone', 'Flash Sale TechZone', NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), 1
WHERE NOT EXISTS (SELECT 1 FROM flash_sales WHERE status = 1);

INSERT INTO flash_sale_items (flash_sale_id, product_id, sale_price, discount_percent, quantity_limit, sale_quantity, sold_quantity)
SELECT fs.id, p.id, COALESCE(p.sale_price, p.price * 0.9), 10, 30, 30, p.sold_count
FROM flash_sales fs
JOIN products p ON p.is_flash_sale = 1
WHERE fs.status = 1
AND NOT EXISTS (
  SELECT 1 FROM flash_sale_items x WHERE x.flash_sale_id = fs.id AND x.product_id = p.id
);

INSERT INTO product_images (product_id, image_path, is_primary, sort_order, display_order)
SELECT p.id, 'landing_monitor.png', 0, 20, 20 FROM products p
WHERE p.slug = 'samsung-odyssey-g5-27-165hz'
AND NOT EXISTS (SELECT 1 FROM product_images i WHERE i.product_id = p.id AND i.image_path = 'landing_monitor.png');
INSERT INTO product_images (product_id, image_path, is_primary, sort_order, display_order)
SELECT p.id, 'landing_hero.png', 0, 30, 30 FROM products p
WHERE p.slug = 'samsung-odyssey-g5-27-165hz'
AND NOT EXISTS (SELECT 1 FROM product_images i WHERE i.product_id = p.id AND i.image_path = 'landing_hero.png');

INSERT INTO product_specifications (product_id, spec_name, spec_value, spec_icon, display_order, is_highlight)
SELECT p.id, 'Kích thước', '27 inch', 'fa-display', 10, 1 FROM products p
WHERE p.slug = 'samsung-odyssey-g5-27-165hz'
AND NOT EXISTS (SELECT 1 FROM product_specifications s WHERE s.product_id = p.id AND s.spec_name = 'Kích thước');
INSERT INTO product_specifications (product_id, spec_name, spec_value, spec_icon, display_order, is_highlight)
SELECT p.id, 'Độ phân giải', 'QHD 2560x1440', 'fa-up-right-and-down-left-from-center', 20, 1 FROM products p
WHERE p.slug = 'samsung-odyssey-g5-27-165hz'
AND NOT EXISTS (SELECT 1 FROM product_specifications s WHERE s.product_id = p.id AND s.spec_name = 'Độ phân giải');
INSERT INTO product_specifications (product_id, spec_name, spec_value, spec_icon, display_order, is_highlight)
SELECT p.id, 'Tần số quét', '165Hz', 'fa-gauge-high', 30, 1 FROM products p
WHERE p.slug = 'samsung-odyssey-g5-27-165hz'
AND NOT EXISTS (SELECT 1 FROM product_specifications s WHERE s.product_id = p.id AND s.spec_name = 'Tần số quét');
INSERT INTO product_specifications (product_id, spec_name, spec_value, spec_icon, display_order, is_highlight)
SELECT p.id, 'Thời gian phản hồi', '1ms', 'fa-bolt', 40, 1 FROM products p
WHERE p.slug = 'samsung-odyssey-g5-27-165hz'
AND NOT EXISTS (SELECT 1 FROM product_specifications s WHERE s.product_id = p.id AND s.spec_name = 'Thời gian phản hồi');
INSERT INTO product_specifications (product_id, spec_name, spec_value, spec_icon, display_order, is_highlight)
SELECT p.id, 'Tấm nền', 'VA', 'fa-layer-group', 50, 1 FROM products p
WHERE p.slug = 'samsung-odyssey-g5-27-165hz'
AND NOT EXISTS (SELECT 1 FROM product_specifications s WHERE s.product_id = p.id AND s.spec_name = 'Tấm nền');
INSERT INTO product_specifications (product_id, spec_name, spec_value, spec_icon, display_order, is_highlight)
SELECT p.id, 'Độ sáng', '250 nits', 'fa-sun', 60, 1 FROM products p
WHERE p.slug = 'samsung-odyssey-g5-27-165hz'
AND NOT EXISTS (SELECT 1 FROM product_specifications s WHERE s.product_id = p.id AND s.spec_name = 'Độ sáng');
INSERT INTO product_specifications (product_id, spec_name, spec_value, spec_icon, display_order, is_highlight)
SELECT p.id, 'Cổng kết nối', 'HDMI, DP', 'fa-link', 70, 0 FROM products p
WHERE p.slug = 'samsung-odyssey-g5-27-165hz'
AND NOT EXISTS (SELECT 1 FROM product_specifications s WHERE s.product_id = p.id AND s.spec_name = 'Cổng kết nối');

INSERT INTO product_option_groups (product_id, group_name, display_order)
SELECT p.id, 'Kích thước màn hình', 10 FROM products p
WHERE p.slug = 'samsung-odyssey-g5-27-165hz'
AND NOT EXISTS (SELECT 1 FROM product_option_groups g WHERE g.product_id = p.id AND g.group_name = 'Kích thước màn hình');

INSERT INTO product_option_values (group_id, value_name, price_adjustment, is_default, display_order)
SELECT g.id, '27 inch', 0, 1, 10 FROM product_option_groups g JOIN products p ON p.id = g.product_id
WHERE p.slug = 'samsung-odyssey-g5-27-165hz' AND g.group_name = 'Kích thước màn hình'
AND NOT EXISTS (SELECT 1 FROM product_option_values v WHERE v.group_id = g.id AND v.value_name = '27 inch');
INSERT INTO product_option_values (group_id, value_name, price_adjustment, is_default, display_order)
SELECT g.id, '32 inch', 1800000, 0, 20 FROM product_option_groups g JOIN products p ON p.id = g.product_id
WHERE p.slug = 'samsung-odyssey-g5-27-165hz' AND g.group_name = 'Kích thước màn hình'
AND NOT EXISTS (SELECT 1 FROM product_option_values v WHERE v.group_id = g.id AND v.value_name = '32 inch');

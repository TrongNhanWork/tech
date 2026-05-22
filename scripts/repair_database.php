<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Ho_Chi_Minh');

$isCli = PHP_SAPI === 'cli';
if (!$isCli) {
    header('Content-Type: text/plain; charset=utf-8');
    $token = (string) ($_GET['token'] ?? '');
    if ($token !== 'techzone-repair-2026') {
        http_response_code(403);
        echo "TechZone database repair\n";
        echo "Mở lại với token: /Tech/scripts/repair_database.php?token=techzone-repair-2026\n";
        exit;
    }
}

$root = dirname(__DIR__);
$config = require $root . '/config/database.php';
$dbConfig = $config['db'];

function line(string $message): void
{
    echo $message . PHP_EOL;
}

function ident(string $name): string
{
    if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
        throw new InvalidArgumentException('Invalid identifier: ' . $name);
    }

    return '`' . $name . '`';
}

function connectWithoutDatabase(array $dbConfig): PDO
{
    $dsn = sprintf('mysql:host=%s;charset=utf8mb4', $dbConfig['host']);
    return new PDO($dsn, $dbConfig['user'], $dbConfig['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
    ]);
}

function connectDatabase(array $dbConfig): PDO
{
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $dbConfig['host'], $dbConfig['name']);
    return new PDO($dsn, $dbConfig['user'], $dbConfig['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
    ]);
}

function tableExists(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?'
    );
    $stmt->execute([$table]);
    return (int) $stmt->fetchColumn() > 0;
}

function columnExists(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?'
    );
    $stmt->execute([$table, $column]);
    return (int) $stmt->fetchColumn() > 0;
}

function tableCount(PDO $pdo): int
{
    $stmt = $pdo->query('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()');
    return (int) $stmt->fetchColumn();
}

function addColumn(PDO $pdo, string $table, string $column, string $definition): void
{
    if (!tableExists($pdo, $table)) {
        line("[skip] Bảng {$table} chưa tồn tại.");
        return;
    }

    if (columnExists($pdo, $table, $column)) {
        line("[ok] {$table}.{$column} đã tồn tại.");
        return;
    }

    $pdo->exec('ALTER TABLE ' . ident($table) . ' ADD COLUMN ' . ident($column) . ' ' . $definition);
    line("[add] Đã thêm cột {$table}.{$column}.");
}

function execSqlFile(PDO $pdo, string $file): void
{
    if (!is_file($file)) {
        throw new RuntimeException('Không tìm thấy SQL file: ' . $file);
    }

    $sql = file_get_contents($file);
    $sql = preg_replace('/^\s*--.*$/m', '', (string) $sql);
    $statements = preg_split('/;\s*(?:\r?\n|$)/', (string) $sql);
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if ($statement === '') {
            continue;
        }
        $pdo->exec($statement);
    }
}

function scalar(PDO $pdo, string $sql, array $params = []): mixed
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

function upsertBy(PDO $pdo, string $table, string $keyColumn, mixed $keyValue, array $data): int
{
    $id = scalar($pdo, 'SELECT id FROM ' . ident($table) . ' WHERE ' . ident($keyColumn) . ' = ? LIMIT 1', [$keyValue]);
    if ($id) {
        $assignments = [];
        $params = [];
        foreach ($data as $column => $value) {
            $assignments[] = ident($column) . ' = ?';
            $params[] = $value;
        }
        $params[] = (int) $id;
        $pdo->prepare('UPDATE ' . ident($table) . ' SET ' . implode(', ', $assignments) . ' WHERE id = ?')->execute($params);
        return (int) $id;
    }

    $insert = $data;
    $insert[$keyColumn] = $keyValue;
    $columns = array_keys($insert);
    $placeholders = implode(', ', array_fill(0, count($columns), '?'));
    $pdo->prepare(
        'INSERT INTO ' . ident($table) . ' (' . implode(', ', array_map('ident', $columns)) . ') VALUES (' . $placeholders . ')'
    )->execute(array_values($insert));

    return (int) $pdo->lastInsertId();
}

function upsertCategory(PDO $pdo, string $slug, string $name, string $icon, ?string $parentSlug, string $image, int $order): int
{
    $parentId = null;
    if ($parentSlug !== null) {
        $parentId = scalar($pdo, 'SELECT id FROM categories WHERE slug = ? LIMIT 1', [$parentSlug]) ?: null;
    }

    return upsertBy($pdo, 'categories', 'slug', $slug, [
        'parent_id' => $parentId,
        'name' => $name,
        'icon' => $icon,
        'image' => $image,
        'display_order' => $order,
        'status' => 1,
    ]);
}

function upsertBanner(PDO $pdo, string $position, int $order, string $title, string $subtitle, string $image, string $link): void
{
    $id = scalar($pdo, 'SELECT id FROM banners WHERE position = ? AND display_order = ? LIMIT 1', [$position, $order]);
    if (!$id) {
        $id = scalar($pdo, 'SELECT id FROM banners WHERE position = ? AND title = ? LIMIT 1', [$position, $title]);
    }

    if ($id) {
        $pdo->prepare(
            'UPDATE banners SET title = ?, subtitle = ?, image = ?, link = ?, sort_order = ?, display_order = ?, status = 1 WHERE id = ?'
        )->execute([$title, $subtitle, $image, $link, $order, $order, (int) $id]);
        return;
    }

    $pdo->prepare(
        'INSERT INTO banners (title, subtitle, image, link, position, sort_order, display_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, 1)'
    )->execute([$title, $subtitle, $image, $link, $position, $order, $order]);
}

function upsertServiceFeature(PDO $pdo, int $order, string $title, string $description, string $icon): void
{
    $id = scalar($pdo, 'SELECT id FROM service_features WHERE display_order = ? LIMIT 1', [$order]);
    if (!$id) {
        $id = scalar($pdo, 'SELECT id FROM service_features WHERE title = ? LIMIT 1', [$title]);
    }

    if ($id) {
        $pdo->prepare(
            'UPDATE service_features SET title = ?, description = ?, icon = ?, display_order = ?, status = 1 WHERE id = ?'
        )->execute([$title, $description, $icon, $order, (int) $id]);
        return;
    }

    $pdo->prepare(
        'INSERT INTO service_features (title, description, icon, display_order, status) VALUES (?, ?, ?, ?, 1)'
    )->execute([$title, $description, $icon, $order]);
}

function upsertProductSpec(PDO $pdo, int $productId, int $order, string $name, string $value, string $icon, int $highlight): void
{
    $id = scalar($pdo, 'SELECT id FROM product_specifications WHERE product_id = ? AND display_order = ? LIMIT 1', [$productId, $order]);
    if (!$id) {
        $id = scalar($pdo, 'SELECT id FROM product_specifications WHERE product_id = ? AND spec_name = ? LIMIT 1', [$productId, $name]);
    }

    if ($id) {
        $pdo->prepare(
            'UPDATE product_specifications SET spec_name = ?, spec_value = ?, spec_icon = ?, display_order = ?, is_highlight = ? WHERE id = ?'
        )->execute([$name, $value, $icon, $order, $highlight, (int) $id]);
        return;
    }

    $pdo->prepare(
        'INSERT INTO product_specifications (product_id, spec_name, spec_value, spec_icon, display_order, is_highlight) VALUES (?, ?, ?, ?, ?, ?)'
    )->execute([$productId, $name, $value, $icon, $order, $highlight]);
}

function upsertOptionGroup(PDO $pdo, int $productId, int $order, string $name): int
{
    $id = scalar($pdo, 'SELECT id FROM product_option_groups WHERE product_id = ? AND display_order = ? LIMIT 1', [$productId, $order]);
    if (!$id) {
        $id = scalar($pdo, 'SELECT id FROM product_option_groups WHERE product_id = ? AND group_name = ? LIMIT 1', [$productId, $name]);
    }

    if ($id) {
        $pdo->prepare('UPDATE product_option_groups SET group_name = ?, display_order = ? WHERE id = ?')->execute([$name, $order, (int) $id]);
        return (int) $id;
    }

    $pdo->prepare('INSERT INTO product_option_groups (product_id, group_name, display_order) VALUES (?, ?, ?)')->execute([$productId, $name, $order]);
    return (int) $pdo->lastInsertId();
}

function upsertOptionValue(PDO $pdo, int $groupId, int $order, string $value, float $adjustment, int $default): void
{
    $id = scalar($pdo, 'SELECT id FROM product_option_values WHERE group_id = ? AND display_order = ? LIMIT 1', [$groupId, $order]);
    if (!$id) {
        $id = scalar($pdo, 'SELECT id FROM product_option_values WHERE group_id = ? AND value_name = ? LIMIT 1', [$groupId, $value]);
    }

    if ($id) {
        $pdo->prepare(
            'UPDATE product_option_values SET value_name = ?, price_adjustment = ?, is_default = ?, display_order = ? WHERE id = ?'
        )->execute([$value, $adjustment, $default, $order, (int) $id]);
        return;
    }

    $pdo->prepare(
        'INSERT INTO product_option_values (group_id, value_name, price_adjustment, is_default, display_order) VALUES (?, ?, ?, ?, ?)'
    )->execute([$groupId, $value, $adjustment, $default, $order]);
}

try {
    line('=== TechZone database repair ===');

    $adminPdo = connectWithoutDatabase($dbConfig);
    $dbName = str_replace('`', '``', (string) $dbConfig['name']);
    $adminPdo->exec('CREATE DATABASE IF NOT EXISTS `' . $dbName . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    line('[ok] Database `' . $dbConfig['name'] . '` sẵn sàng.');

    $pdo = connectDatabase($dbConfig);
    $pdo->exec('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('ALTER DATABASE `' . $dbName . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

    if (!tableExists($pdo, 'roles')) {
        if (tableCount($pdo) === 0) {
            line('[base] Database rỗng, đang import database/schema.sql...');
            execSqlFile($pdo, $root . '/database/schema.sql');
            line('[base] Import schema.sql xong.');
        } else {
            line('[warn] Database có bảng nhưng thiếu bảng roles. Hãy backup rồi import database/schema.sql vào database rỗng nếu cần.');
        }
    }

    addColumn($pdo, 'users', 'remember_token', 'VARCHAR(100) NULL AFTER password');
    addColumn($pdo, 'users', 'reset_token', 'VARCHAR(100) NULL AFTER remember_token');
    addColumn($pdo, 'users', 'reset_expires_at', 'DATETIME NULL AFTER reset_token');
    addColumn($pdo, 'users', 'avatar', 'VARCHAR(255) NULL AFTER reset_expires_at');
    addColumn($pdo, 'users', 'status', "ENUM('active','locked') DEFAULT 'active' AFTER avatar");

    addColumn($pdo, 'categories', 'image', 'VARCHAR(255) NULL AFTER icon');
    addColumn($pdo, 'categories', 'display_order', 'INT DEFAULT 0 AFTER image');
    addColumn($pdo, 'categories', 'updated_at', 'TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER created_at');

    addColumn($pdo, 'product_images', 'display_order', 'INT DEFAULT 0 AFTER sort_order');
    addColumn($pdo, 'product_images', 'created_at', 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER display_order');

    addColumn($pdo, 'banners', 'subtitle', 'VARCHAR(255) NULL AFTER title');
    addColumn($pdo, 'banners', 'display_order', 'INT DEFAULT 0 AFTER sort_order');
    addColumn($pdo, 'banners', 'created_at', 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER status');
    addColumn($pdo, 'banners', 'updated_at', 'TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER created_at');

    addColumn($pdo, 'flash_sales', 'title', 'VARCHAR(150) NULL AFTER name');
    addColumn($pdo, 'flash_sales', 'start_time', 'DATETIME NULL AFTER title');
    addColumn($pdo, 'flash_sales', 'end_time', 'DATETIME NULL AFTER start_time');
    addColumn($pdo, 'flash_sales', 'created_at', 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER status');
    addColumn($pdo, 'flash_sales', 'updated_at', 'TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER created_at');

    addColumn($pdo, 'flash_sale_items', 'discount_percent', 'DECIMAL(5,2) DEFAULT 0 AFTER sale_price');
    addColumn($pdo, 'flash_sale_items', 'sale_quantity', 'INT DEFAULT 0 AFTER discount_percent');
    addColumn($pdo, 'flash_sale_items', 'display_order', 'INT DEFAULT 0 AFTER sold_quantity');
    addColumn($pdo, 'flash_sale_items', 'created_at', 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER display_order');

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS product_specifications (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS product_option_groups (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NOT NULL,
            group_name VARCHAR(150) NOT NULL,
            display_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
            INDEX idx_product_option_groups_product (product_id, display_order)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS product_option_values (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS product_badges (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(80) NOT NULL,
            bg_color VARCHAR(20) DEFAULT '#EF233C',
            text_color VARCHAR(20) DEFAULT '#FFFFFF',
            icon VARCHAR(80) NULL,
            status TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS product_badge_map (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NOT NULL,
            badge_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_product_badge (product_id, badge_id),
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
            FOREIGN KEY (badge_id) REFERENCES product_badges(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS service_features (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(150) NOT NULL,
            description VARCHAR(255) NULL,
            icon VARCHAR(80) DEFAULT 'fa-circle-check',
            display_order INT DEFAULT 0,
            status TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
    line('[ok] Các bảng dynamic đã sẵn sàng.');

    if (tableExists($pdo, 'categories')) {
        $parents = [
            ['laptop', 'Laptop', 'fa-laptop', null, 'landing_hero.png', 10],
            ['pc-gaming', 'PC Gaming', 'fa-computer', null, 'landing_monitor.png', 20],
            ['man-hinh', 'Màn hình', 'fa-display', null, 'landing_monitor.png', 30],
            ['linh-kien-may-tinh', 'Linh kiện', 'fa-microchip', null, 'landing_keyboard.png', 40],
            ['phu-kien-cong-nghe', 'Phụ kiện', 'fa-headphones', null, 'landing_headset.png', 50],
            ['thiet-bi-ngoai-vi', 'Thiết bị ngoại vi', 'fa-keyboard', null, 'landing_keyboard.png', 60],
        ];
        foreach ($parents as $category) {
            upsertCategory($pdo, ...$category);
        }

        $children = [
            ['laptop-gaming', 'Laptop Gaming', 'fa-laptop', 'laptop', 'landing_hero.png', 11],
            ['laptop-van-phong', 'Laptop Văn phòng', 'fa-laptop', 'laptop', 'landing_hero.png', 12],
            ['laptop-do-hoa', 'Laptop Đồ họa', 'fa-laptop-code', 'laptop', 'landing_hero.png', 13],
            ['man-hinh-gaming', 'Màn hình Gaming', 'fa-display', 'man-hinh', 'landing_monitor.png', 31],
            ['man-hinh-do-hoa', 'Màn hình Đồ họa', 'fa-display', 'man-hinh', 'landing_monitor.png', 32],
            ['card-man-hinh', 'Card màn hình', 'fa-tv', 'linh-kien-may-tinh', 'landing_monitor.png', 41],
            ['cpu', 'CPU', 'fa-microchip', 'linh-kien-may-tinh', 'landing_keyboard.png', 42],
            ['ram', 'RAM', 'fa-memory', 'linh-kien-may-tinh', 'landing_keyboard.png', 43],
            ['mainboard', 'Mainboard', 'fa-server', 'linh-kien-may-tinh', 'landing_keyboard.png', 44],
            ['ssd-hdd', 'SSD/HDD', 'fa-hard-drive', 'linh-kien-may-tinh', 'landing_keyboard.png', 45],
            ['ban-phim-co', 'Bàn phím cơ', 'fa-keyboard', 'phu-kien-cong-nghe', 'landing_keyboard.png', 51],
            ['chuot-gaming', 'Chuột gaming', 'fa-computer-mouse', 'phu-kien-cong-nghe', 'landing_keyboard.png', 52],
            ['tai-nghe', 'Tai nghe', 'fa-headphones', 'phu-kien-cong-nghe', 'landing_headset.png', 53],
        ];
        foreach ($children as $category) {
            upsertCategory($pdo, ...$category);
        }
        line('[seed] Danh mục/mega menu đã được chuẩn hóa.');
    }

    if (tableExists($pdo, 'roles')) {
        $roleId = upsertBy($pdo, 'roles', 'slug', 'super-admin', ['name' => 'Super Admin']);
        upsertBy($pdo, 'roles', 'slug', 'admin', ['name' => 'Admin']);
        upsertBy($pdo, 'roles', 'slug', 'warehouse', ['name' => 'Nhân viên kho']);
        upsertBy($pdo, 'roles', 'slug', 'customer-service', ['name' => 'Nhân viên CSKH']);
        upsertBy($pdo, 'roles', 'slug', 'sales', ['name' => 'Nhân viên bán hàng']);
        upsertBy($pdo, 'roles', 'slug', 'accounting', ['name' => 'Kế toán']);
        upsertBy($pdo, 'roles', 'slug', 'marketing', ['name' => 'Marketing']);
        upsertBy($pdo, 'roles', 'slug', 'customer', ['name' => 'Khách hàng']);

        if (tableExists($pdo, 'users')) {
            $adminExists = scalar($pdo, 'SELECT id FROM users WHERE email = ? LIMIT 1', ['admin@techzone.local']);
            if (!$adminExists) {
                $pdo->prepare(
                    'INSERT INTO users (role_id, name, email, phone, password, status) VALUES (?, ?, ?, ?, ?, ?)'
                )->execute([$roleId, 'Admin TechZone', 'admin@techzone.local', '19001234', password_hash('password', PASSWORD_DEFAULT), 'active']);
                line('[seed] Đã tạo admin mặc định: admin@techzone.local / password');
            }
        }
    }

    if (tableExists($pdo, 'brands')) {
        upsertBy($pdo, 'brands', 'slug', 'samsung', [
            'name' => 'Samsung',
            'country' => 'Hàn Quốc',
            'website' => 'https://www.samsung.com',
            'description' => 'Thương hiệu công nghệ nổi tiếng toàn cầu.',
            'status' => 1,
        ]);
        upsertBy($pdo, 'brands', 'slug', 'asus', ['name' => 'ASUS', 'country' => 'Đài Loan', 'website' => 'https://www.asus.com', 'description' => 'Laptop, linh kiện và gaming gear.', 'status' => 1]);
        upsertBy($pdo, 'brands', 'slug', 'msi', ['name' => 'MSI', 'country' => 'Đài Loan', 'website' => 'https://www.msi.com', 'description' => 'Thiết bị gaming hiệu năng cao.', 'status' => 1]);
    }

    $monitorCategoryId = tableExists($pdo, 'categories') ? scalar($pdo, 'SELECT id FROM categories WHERE slug = ? LIMIT 1', ['man-hinh']) : null;
    $samsungBrandId = tableExists($pdo, 'brands') ? scalar($pdo, 'SELECT id FROM brands WHERE slug = ? LIMIT 1', ['samsung']) : null;
    if ($monitorCategoryId && $samsungBrandId && tableExists($pdo, 'products')) {
        $productId = scalar($pdo, 'SELECT id FROM products WHERE slug = ? LIMIT 1', ['samsung-odyssey-g5-27-165hz']);
        if (!$productId) {
            $pdo->prepare(
                'INSERT INTO products (category_id, brand_id, name, slug, sku, thumbnail, short_description, description, price, sale_price, stock, sold_count, rating_avg, warranty_months, is_featured, is_flash_sale, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 1, "active")'
            )->execute([
                $monitorCategoryId,
                $samsungBrandId,
                'Samsung Odyssey G5 27 inch 165Hz',
                'samsung-odyssey-g5-27-165hz',
                'MNT-SAM-G5-27-165',
                'landing_monitor.png',
                'Màn hình gaming cong QHD 165Hz, phản hồi 1ms, phù hợp chơi game và làm việc đa nhiệm.',
                'Samsung Odyssey G5 mang đến trải nghiệm hình ảnh sắc nét với độ phân giải QHD, tần số quét cao và thiết kế hiện đại.',
                7190000,
                6290000,
                18,
                36,
                4.8,
                36,
            ]);
            $productId = (int) $pdo->lastInsertId();
            line('[seed] Đã tạo sản phẩm demo Samsung Odyssey G5.');
        }

        $pdo->prepare('UPDATE products SET thumbnail = ?, short_description = ?, sale_price = ?, price = ?, stock = ?, rating_avg = ?, warranty_months = ?, is_featured = 1, is_flash_sale = 1 WHERE id = ?')->execute([
            'landing_monitor.png',
            'Màn hình gaming cong QHD 165Hz.',
            6290000,
            7190000,
            18,
            4.8,
            36,
            (int) $productId,
        ]);

        if (tableExists($pdo, 'product_images')) {
            foreach ([['landing_monitor.png', 1, 10], ['landing_hero.png', 0, 20], ['landing_keyboard.png', 0, 30]] as $image) {
                $exists = scalar($pdo, 'SELECT id FROM product_images WHERE product_id = ? AND image_path = ? LIMIT 1', [(int) $productId, $image[0]]);
                if ($exists) {
                    $pdo->prepare('UPDATE product_images SET is_primary = ?, sort_order = ?, display_order = ? WHERE id = ?')->execute([$image[1], $image[2], $image[2], (int) $exists]);
                } else {
                    $pdo->prepare('INSERT INTO product_images (product_id, image_path, is_primary, sort_order, display_order) VALUES (?, ?, ?, ?, ?)')->execute([(int) $productId, $image[0], $image[1], $image[2], $image[2]]);
                }
            }
        }

        $specs = [
            [10, 'Kích thước', '27 inch', 'fa-display', 1],
            [20, 'Độ phân giải', 'QHD 2560x1440', 'fa-up-right-and-down-left-from-center', 1],
            [30, 'Tần số quét', '165Hz', 'fa-gauge-high', 1],
            [40, 'Thời gian phản hồi', '1ms', 'fa-bolt', 1],
            [50, 'Tấm nền', 'VA', 'fa-layer-group', 1],
            [60, 'Độ sáng', '250 nits', 'fa-sun', 1],
            [70, 'Cổng kết nối', 'HDMI, DP', 'fa-link', 0],
        ];
        foreach ($specs as $spec) {
            upsertProductSpec($pdo, (int) $productId, ...$spec);
        }

        $optionGroupId = upsertOptionGroup($pdo, (int) $productId, 10, 'Kích thước màn hình');
        upsertOptionValue($pdo, $optionGroupId, 10, '27 inch', 0, 1);
        upsertOptionValue($pdo, $optionGroupId, 20, '32 inch', 1800000, 0);

        $badges = [
            ['HOT', '#F59E0B', '#FFFFFF', 'fa-fire'],
            ['NEW', '#2563EB', '#FFFFFF', 'fa-sparkles'],
            ['Official Store', '#0F172A', '#FFFFFF', 'fa-shield-halved'],
        ];
        foreach ($badges as $badge) {
            $badgeId = upsertBy($pdo, 'product_badges', 'name', $badge[0], [
                'bg_color' => $badge[1],
                'text_color' => $badge[2],
                'icon' => $badge[3],
                'status' => 1,
            ]);
            $exists = scalar($pdo, 'SELECT id FROM product_badge_map WHERE product_id = ? AND badge_id = ? LIMIT 1', [(int) $productId, $badgeId]);
            if (!$exists) {
                $pdo->prepare('INSERT INTO product_badge_map (product_id, badge_id) VALUES (?, ?)')->execute([(int) $productId, $badgeId]);
            }
        }

        line('[seed] Gallery, thông số, option và badge sản phẩm đã được chuẩn hóa.');
    }

    if (tableExists($pdo, 'service_features')) {
        upsertServiceFeature($pdo, 10, 'Chính hãng 100%', 'Cam kết hàng chính hãng', 'fa-shield-halved');
        upsertServiceFeature($pdo, 20, 'Giao hàng nhanh', 'Toàn quốc, siêu tốc', 'fa-truck-fast');
        upsertServiceFeature($pdo, 30, 'Đổi trả dễ dàng', 'Trong 7 ngày', 'fa-rotate-left');
        upsertServiceFeature($pdo, 40, 'Hỗ trợ kỹ thuật 24/7', 'Tận tâm, chuyên nghiệp', 'fa-headset');
        upsertServiceFeature($pdo, 50, 'Trả góp 0%', 'Lãi suất, thủ tục nhanh', 'fa-credit-card');
        line('[seed] Cam kết dịch vụ đã được chuẩn hóa.');
    }

    if (tableExists($pdo, 'banners')) {
        upsertBanner($pdo, 'home_hero_main', 10, 'Nâng cấp trải nghiệm game đỉnh cao', 'Hiệu năng mạnh mẽ, hình ảnh sắc nét và linh kiện chính hãng.', 'landing_hero.png', 'products');
        upsertBanner($pdo, 'home_hero_side', 10, 'Laptop mới 2026', 'Hiệu năng vượt trội', 'landing_hero.png', 'products?category=laptop');
        upsertBanner($pdo, 'home_hero_side', 20, 'PC Gaming', 'Sẵn sàng chiến mọi game', 'landing_monitor.png', 'products?category=pc-gaming');
        upsertBanner($pdo, 'home_hero_side', 30, 'Voucher giảm giá', 'Giảm đến 2.000.000đ', 'landing_keyboard.png', 'products?sale=1');
        upsertBanner($pdo, 'home_middle', 10, 'Build PC Gaming', 'Tự chọn linh kiện, kiểm tra tương thích, thêm toàn bộ vào giỏ.', 'landing_monitor.png', 'build-pc');
        line('[seed] Banner trang chủ đã được chuẩn hóa.');
    }

    if (tableExists($pdo, 'flash_sales') && tableExists($pdo, 'flash_sale_items') && tableExists($pdo, 'products')) {
        $flashId = scalar($pdo, 'SELECT id FROM flash_sales WHERE name = ? LIMIT 1', ['Flash Sale TechZone']);
        if ($flashId) {
            $pdo->prepare('UPDATE flash_sales SET title = ?, starts_at = NOW(), ends_at = DATE_ADD(NOW(), INTERVAL 7 DAY), start_time = NOW(), end_time = DATE_ADD(NOW(), INTERVAL 7 DAY), status = 1 WHERE id = ?')->execute(['Flash Sale TechZone', (int) $flashId]);
        } else {
            $pdo->prepare('INSERT INTO flash_sales (name, title, starts_at, ends_at, start_time, end_time, status) VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), 1)')->execute(['Flash Sale TechZone', 'Flash Sale TechZone']);
            $flashId = (int) $pdo->lastInsertId();
        }

        $flashProducts = $pdo->query('SELECT id, price, sale_price, sold_count FROM products WHERE is_flash_sale = 1 ORDER BY id LIMIT 8')->fetchAll();
        foreach ($flashProducts as $product) {
            $exists = scalar($pdo, 'SELECT id FROM flash_sale_items WHERE flash_sale_id = ? AND product_id = ? LIMIT 1', [(int) $flashId, (int) $product['id']]);
            $salePrice = (float) ($product['sale_price'] ?: ((float) $product['price'] * 0.9));
            if ($exists) {
                $pdo->prepare('UPDATE flash_sale_items SET sale_price = ?, discount_percent = 10, quantity_limit = 30, sale_quantity = 30, sold_quantity = ? WHERE id = ?')->execute([$salePrice, (int) $product['sold_count'], (int) $exists]);
            } else {
                $pdo->prepare('INSERT INTO flash_sale_items (flash_sale_id, product_id, sale_price, discount_percent, quantity_limit, sale_quantity, sold_quantity) VALUES (?, ?, ?, 10, 30, 30, ?)')->execute([(int) $flashId, (int) $product['id'], $salePrice, (int) $product['sold_count']]);
            }
        }
        line('[seed] Flash Sale đang hoạt động đã được chuẩn hóa.');
    }

    if (tableExists($pdo, 'notifications')) {
        $exists = scalar($pdo, 'SELECT id FROM notifications WHERE type = ? AND title = ? LIMIT 1', ['system', 'Database đã được kiểm tra']);
        if (!$exists) {
            $pdo->prepare('INSERT INTO notifications (type, title, message, target_url, is_read) VALUES (?, ?, ?, ?, 0)')->execute([
                'system',
                'Database đã được kiểm tra',
                'Script repair_database.php đã bổ sung các bảng/cột còn thiếu cho TechZone.',
                'admin',
            ]);
        }
    }

    line('=== Hoàn tất. Hãy mở lại /Tech/index.php?url=admin để kiểm tra. ===');
} catch (Throwable $exception) {
    http_response_code(500);
    line('[error] ' . $exception->getMessage());
    line($exception->getFile() . ':' . $exception->getLine());
    exit(1);
}

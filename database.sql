

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(60) DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    vip_points INT DEFAULT 1450,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS hero_slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_ar VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    subtitle_ar TEXT,
    subtitle_en TEXT,
    badge_ar VARCHAR(120) DEFAULT 'تشكيلة الموسم الجديد',
    badge_en VARCHAR(120) DEFAULT 'NEW SEASON RUNWAY',
    btn_ar VARCHAR(100) DEFAULT 'تسوقي التشكيلة',
    btn_en VARCHAR(100) DEFAULT 'Shop Collection',
    button_link VARCHAR(255) DEFAULT 'shop.php',
    image_path VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 1,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS promo_banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_ar VARCHAR(200) NOT NULL,
    title_en VARCHAR(200) NOT NULL,
    subtitle_ar VARCHAR(255) NOT NULL,
    subtitle_en VARCHAR(255) NOT NULL,
    coupon_code VARCHAR(50) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    link_url VARCHAR(255) DEFAULT 'shop.php',
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(40) NOT NULL UNIQUE,
    name_ar VARCHAR(220) NOT NULL,
    name_en VARCHAR(220) NOT NULL,
    category VARCHAR(80) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2) NULL,
    sizes_csv VARCHAR(120) DEFAULT 'XS,S,M,L,XL',
    colors_csv VARCHAR(150) DEFAULT 'أسود,عاجي,بيج',
    rating DECIMAL(2,1) DEFAULT 4.9,
    sold_count INT DEFAULT 240,
    is_flash_sale TINYINT(1) DEFAULT 0,
    image_main VARCHAR(255) NOT NULL,
    image_hover VARCHAR(255) NOT NULL,
    description_ar TEXT,
    description_en TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    discount_percent INT NOT NULL,
    min_order DECIMAL(10,2) DEFAULT 0.00,
    label_ar VARCHAR(150) NOT NULL,
    label_en VARCHAR(150) NOT NULL,
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(30) NOT NULL UNIQUE,
    user_id INT NULL,
    customer_name VARCHAR(150) NOT NULL,
    customer_phone VARCHAR(60) NOT NULL,
    shipping_city VARCHAR(100) NOT NULL,
    shipping_address TEXT NOT NULL,
    payment_method VARCHAR(80) NOT NULL,
    coupon_used VARCHAR(50) DEFAULT '',
    subtotal DECIMAL(10,2) NOT NULL,
    discount_amount DECIMAL(10,2) DEFAULT 0.00,
    total_amount DECIMAL(10,2) NOT NULL,
    items_json LONGTEXT NOT NULL,
    status ENUM('confirmed', 'packed', 'shipped', 'delivered') DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

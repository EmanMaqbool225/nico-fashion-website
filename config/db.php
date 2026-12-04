<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'ar';
$DIR  = $LANG === 'en' ? 'ltr' : 'rtl';

function t(string $ar, string $en): string {
    global $LANG;
    return $LANG === 'en' ? $en : $ar;
}

$DB_HOST = 'mysql-eman-pro.alwaysdata.net';
$DB_USER = 'eman-pro';
$DB_PASS = '';
$DB_NAME = 'eman-pro_nico-fashion_db';

try {
    $pdoRoot = new PDO("mysql:host=$DB_HOST;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("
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

        CREATE TABLE IF NOT EXISTS site_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB;
    ");

    // Default Admin (admin / admin123)
    if ((int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)")
            ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'NICO Fashion Director']);
    }

    // Demo VIP Shopper (sara@nico-fashion.io / demo1234)
    $chkUser = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chkUser->execute(['sara@nico-fashion.io']);
    $demoUserId = $chkUser->fetchColumn();
    if (!$demoUserId) {
        $pdo->prepare("INSERT INTO users (full_name, email, phone, password_hash, vip_points) VALUES (?, ?, ?, ?, 1850)")
            ->execute(['سارة العتيبي — Sara Al-Otaibi', 'sara@nico-fashion.io', '+966 55 910 3344', password_hash('demo1234', PASSWORD_DEFAULT)]);
        $demoUserId = (int)$pdo->lastInsertId();
    }

    // Seed 11 Auto-Rotating Editorial Fashion Model & Runway Hero Slides (As requested: 10+ rich welcoming images!)
    if ((int)$pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn() === 0) {
        $insS = $pdo->prepare("INSERT INTO hero_slides (title_en, title_ar, subtitle_en, subtitle_ar, badge_en, badge_ar, btn_en, btn_ar, button_link, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $slidesData = [
            [
                'NICO AUTUMN / WINTER RUNWAY EDIT',
                'تشكيلة خريف وشتاء NICO الفاخرة',
                'Sculpted tailoring, fluid satin silhouettes, and modern editorial outerwear crafted for effortless elegance.',
                'قصّات عصرية منحوتة، أقمشة ساتان انسيابية، ومعاطف شتوية راقية تمنحك حضوراً استثنائياً في كل مناسبة.',
                'NEW COLLECTION 2026', 'تشكيلة الموسم الجديد',
                'Shop Women Edit', 'تسوقي الأزياء النسائية',
                'shop.php?cat=Women',
                'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=1800&q=85',
                1
            ],
            [
                'MODERN MENSWEAR & TAILORED ESSENTIALS',
                'الأناقة الرجالية العصرية والبدلات المفصلة',
                'Refined linen blazers, structured coats, and monochrome street-luxury staples for the modern gentleman.',
                'بليزرات الكتان الفاخرة، المعاطف المهيكلة، والإطلالات الكلاسيكية العصرية للرجل الأنيق.',
                'NICO MEN STUDIO', 'قسم الرجال الفاخر',
                'Explore Menswear', 'تسوق الأزياء الرجالية',
                'shop.php?cat=Men',
                'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=1800&q=85',
                2
            ],
            [
                'EVENING GOWNS & HAUTE COUTURE SILK',
                'فساتين السهرة والحرير الملكي الفاخر',
                'Statement evening dresses featuring hand-draped pleats and luminous champagne tones.',
                'فساتين سهرة ساحرة بطيّات انسيابية يدوية ودرجات لونية دافئة تخطف الأنظار.',
                'EVENING ATELIER', 'سهرة و مناسبات',
                'Discover Eveningwear', 'اكتشفي فساتين السهرة',
                'shop.php?cat=Dresses',
                'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1800&q=85',
                3
            ],
            [
                'FLASH SALE — UP TO 45% OFF + EXTRA COUPONS',
                'عروض الفلاش الكبرى — خصم حتى 45% + كوبونات إضافية',
                'Use code NICO25 at checkout for an instant 25% discount across all seasonal fashion and accessories.',
                'استخدمي كود الخصم NICO25 عند إتمام الطلب للحصول على خصم فوري 25% على جميع الأزياء والإكسسوارات.',
                'LIMITED FLASH EVENT', 'عروض لفترة محدودة',
                'Shop Flash Deals', 'تسوقي عروض الفلاش',
                'shop.php?flash=1',
                'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1800&q=85',
                4
            ],
            [
                'ITALIAN LEATHER BAGS & STATEMENT ACCESSORIES',
                'حقائب الجلد الفاخرة والإكسسوارات العصرية',
                'Architectural structured handbags, gold-plated eyewear, and timeless finishing touches.',
                'حقائب يد هندسية التصميم، نظارات بإطارات ذهبية، ولمسات تكمّل أناقتك اليومية.',
                'LUXURY ACCESSORIES', 'الحقائب والإكسسوارات',
                'Shop Accessories', 'تسوقي الإكسسوارات',
                'shop.php?cat=Accessories',
                'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=1800&q=85',
                5
            ],
            [
                'URBAN STREETWEAR & MINIMALIST LAYERING',
                'أزياء الستريت وير العصرية والتنسيق اليومي',
                'Oversized wool trench coats, ribbed knitwear, and effortless city-ready silhouettes.',
                'معاطف الترنش الصوفية الواسعة، التريكو الناعم، وإطلالات يومية تجمع الراحة والفخامة.',
                'STREET EDITORIAL', 'إطلالات المدينة',
                'Explore Street Edit', 'استكشفي التشكيلة',
                'shop.php',
                'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=1800&q=85',
                6
            ],
            [
                'PARISIAN CHIC & CASHMERE KNITWEAR',
                'الأناقة الباريسية وكنزات الكشمير الناعمة',
                'Ultra-soft cashmere sweaters and tailored wide-leg trousers in warm neutral palettes.',
                'كنزات الكشمير فائقة النعومة وبناطيل القصة الواسعة بألوان حيادية دافئة وراقية.',
                'CASHMERE CAPSULE', 'كبسولة الكشمير',
                'Shop Knitwear', 'تسوقي التريكو',
                'shop.php?cat=Women',
                'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=1800&q=85',
                7
            ],
            [
                'EXECUTIVE MENSWEAR — SHARP SUITING',
                'البدلات الرسمية والقمصان القطنية الفاخرة',
                'Precision-cut slim and relaxed blazers crafted from breathable European fabrics.',
                'بدلات رسمية وبليزرات بقصّات دقيقة مصنوعة من أجود الأقمشة الأوروبية.',
                'SARTORIAL LINE', 'الخط الرسمي للرجال',
                'Shop Men Blazers', 'تسوق البدلات الرسمية',
                'shop.php?cat=Men',
                'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1800&q=85',
                8
            ],
            [
                'FOOTWEAR GALLERY — SCULPTED HEELS & BOOTS',
                'معرض الأحذية الفاخرة — كعوب وأبوات عصرية',
                'Handcrafted leather ankle boots and minimalist evening heels built for all-day poise.',
                'أبوات جلدية مصاغة بعناية وكعوب مسائية ناعمة تمنحك ثقة وأناقة طوال اليوم.',
                'FOOTWEAR ATELIER', 'الأحذية الفاخرة',
                'Shop Footwear', 'تسوقي الأحذية',
                'shop.php?cat=Accessories',
                'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=1800&q=85',
                9
            ],
            [
                'MONOCHROME EDITORIAL — TIMELESS CONTRAST',
                'تشكيلة الأبيض والأسود الكلاسيكية الخالدة',
                'Bold monochrome silhouettes that transition seamlessly from daytime meetings to evening galas.',
                'تصاميم جريئة بالأبيض والأسود ترافقك بانسيابية من اجتماعات النهار إلى سهرات المساء.',
                'MONOCHROME EDIT', 'تشكيلة المونوكروم',
                'Shop Monochrome', 'تسوقي الآن',
                'shop.php?cat=Dresses',
                'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=1800&q=85',
                10
            ],
            [
                'VIP LOYALTY REWARDS & EXPRESS GLOBAL DELIVERY',
                'مكافآت عضوية NICO VIP وشحن سريع لباب منزلك',
                'Earn points on every order, apply stackable coupons, and pay securely via Apple Pay, Mada, Visa, or Tabby.',
                'اجمعي النقاط مع كل طلب، استخدمي كوبونات الخصم الفورية، وادفعي بأمان عبر مدى، آبل باي، فيزا، أو تابي.',
                'NICO VIP CLUB', 'نادي كبار العملاء',
                'Join VIP Demo', 'دخول حساب VIP تجريبي',
                'login.php?demo=1',
                'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1800&q=85',
                11
            ]
        ];
        foreach ($slidesData as $sl) {
            $insS->execute($sl);
        }
    }

    // Seed Promotional Ad Banners (Like SHEIN Campaign Strips)
    if ((int)$pdo->query("SELECT COUNT(*) FROM promo_banners")->fetchColumn() === 0) {
        $insB = $pdo->prepare("INSERT INTO promo_banners (title_ar, title_en, subtitle_ar, subtitle_en, coupon_code, image_url, link_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insB->execute([
            'إعلان حصري: خصم 25% على أول طلب لكِ في NICO',
            'EXCLUSIVE CAMPAIGN: 25% OFF YOUR FIRST NICO ORDER',
            'انسخي الكوبون وطبّقيه في سلة التسوق فوراً قبل انتهاء العرض',
            'Copy the promo code and apply it in your shopping bag instantly',
            'NICO25',
            'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=85',
            'shop.php'
        ]);
        $insB->execute([
            'مهرجان الفساتين والأزياء المسائية — خصم 35% للطلبات فوق 300 ر.س',
            'EVENING GALA EVENT — 35% OFF ORDERS OVER 300 SAR',
            'تشكيلة العارضات الحصرية متوفرة بجميع المقاسات مع شحن مجاني سريع',
            'Runway model edits available in all sizes with complimentary express shipping',
            'RUNWAY35',
            'https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&w=1600&q=85',
            'shop.php?cat=Dresses'
        ]);
    }

    // Seed Active Discount Coupons
    if ((int)$pdo->query("SELECT COUNT(*) FROM coupons")->fetchColumn() === 0) {
        $insC = $pdo->prepare("INSERT INTO coupons (code, discount_percent, min_order, label_ar, label_en) VALUES (?, ?, ?, ?, ?)");
        $insC->execute(['NICO25', 25, 100, 'خصم ترحيبي 25% على جميع المنتجات', '25% Welcome Discount on All Items']);
        $insC->execute(['RUNWAY35', 35, 300, 'خصم 35% للطلبات فوق 300 ر.س', '35% Off Orders Above 300 SAR']);
        $insC->execute(['VIP50', 50, 600, 'خصم كبار الشخصيات 50% للطلبات فوق 600 ر.س', '50% VIP Tier Discount Above 600 SAR']);
    }

    // Seed 12 Ready-to-Wear Fashion Products with Model Photography (Main + Hover Image)
    if ((int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn() === 0) {
        $insP = $pdo->prepare("
            INSERT INTO products (sku, name_ar, name_en, category, price, old_price, sizes_csv, colors_csv, rating, sold_count, is_flash_sale, image_main, image_hover, description_ar, description_en)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $items = [
            [
                'NC-W-101', 'فستان سهرة ساتان شامبانيا بقصة درابيه', 'Champagne Draped Satin Evening Dress',
                'Dresses', 289.00, 420.00, 'XS,S,M,L,XL', 'شامبانيا,أسود,زمردي', 4.9, 1420, 1,
                'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=85',
                'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=900&q=85',
                'فستان سهرة فاخر من الساتان الحريري اللامع بقصة انسيابية تبرز جمال القوام مع فتحة جانبية أنيقة.',
                'Luminous silk-touch satin evening gown featuring sculptural waist draping and fluid floor-length movement.'
            ],
            [
                'NC-W-102', 'معطف ترنش صوفي طويل بقصة أوروبية', 'Tailored Wool-Blend Long Trench Coat',
                'Women', 349.00, 510.00, 'S,M,L,XL', 'بيج رملي,أسود,كحلي', 4.9, 980, 1,
                'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=900&q=85',
                'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=900&q=85',
                'معطف شتوي أنيق مزود بحزام خصر وأزرار مزدوجة يمنحك إطلالة عارضات الأزياء في باريس وميلانو.',
                'Double-breasted wool-blend overcoat with self-tie belt and structured lapels for effortless Parisian layering.'
            ],
            [
                'NC-W-103', 'طقم بليزر وبنطال واسع الساقين (2 قطعة)', 'Structured Blazer & Wide-Leg Trouser Set',
                'Women', 265.00, 380.00, 'XS,S,M,L', 'عاجي,أسود,موكا', 4.8, 1150, 0,
                'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=900&q=85',
                'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=85',
                'طقم رسمي وعصري متكامل مكون من بليزر محدد الأكتاف وبنطال عالي الخصر بقصة واسعة مريحة.',
                'Two-piece tailored power suit comprising a sharp-shouldered blazer and high-waisted fluid wide-leg trousers.'
            ],
            [
                'NC-M-201', 'بليزر رجالي فاخر بقصة سليم فيت', 'Sartorial Slim-Fit Linen & Wool Blazer',
                'Men', 310.00, 450.00, 'S,M,L,XL,XXL', 'كحلي داكن,أسود,رمادي', 4.9, 860, 1,
                'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=900&q=85',
                'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=900&q=85',
                'بليزر رجالي مصمم بدقة عالية من مزيج الصوف والكتان المسامي المناسب للاجتماعات والمناسبات الرسمية.',
                'Precision-tailored menswear blazer crafted from breathable wool-linen weave with horn buttons.'
            ],
            [
                'NC-M-202', 'معطف رجالي شتوي مبطن بالصوف الفاخر', 'Executive Overcoat in Charcoal Wool',
                'Men', 375.00, 540.00, 'M,L,XL,XXL', 'فحمي,جملي,أسود', 4.8, 640, 0,
                'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=900&q=85',
                'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=900&q=85',
                'معطف رجالي دافئ بقصة كلاسيكية نظيفة يناسب الارتداء فوق البدلات الرسمية أو الإطلالات الكاجوال.',
                'Minimalist single-breasted winter overcoat engineered for warmth and sharp architectural lines.'
            ],
            [
                'NC-D-301', 'فستان ميدي أسود كلاسيكي بأكمام منفوخة', 'Noir Puff-Sleeve Midi Cocktail Dress',
                'Dresses', 215.00, 320.00, 'XS,S,M,L,XL', 'أسود,عنابي', 4.9, 1890, 1,
                'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=900&q=85',
                'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=85',
                'فستان ميدي أسود يجمع بين الرقي الكلاسيكي واللمسة العصرية، مثالي لحفلات العشاء والمناسبات.',
                'Timeless black cocktail midi dress featuring sculpted sleeves and a flattering A-line silhouette.'
            ],
            [
                'NC-A-401', 'حقيبة يد جلدية هندسية بقفل ذهبي', 'Structured Calfskin Top-Handle Bag',
                'Accessories', 195.00, 290.00, 'One Size', 'أسود,جملي,عاجي', 5.0, 2310, 1,
                'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=900&q=85',
                'https://images.unsplash.com/photo-1591561954557-26941169b49e?auto=format&fit=crop&w=900&q=85',
                'حقيبة يد فاخرة بتصميم معماري متين مع حزام كتف قابل للإزالة وقفل معدني مطلي بالذهب.',
                'Architectural top-handle handbag crafted from smooth vegan calfskin with brushed gold hardware.'
            ],
            [
                'NC-A-402', 'حذاء كعب مسائي مدبب بسوار كريستال', 'Crystal-Strap Pointed Evening Heels',
                'Accessories', 179.00, 260.00, '36,37,38,39,40', 'فضي,أسود,ذهبي', 4.8, 1120, 0,
                'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=900&q=85',
                'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=900&q=85',
                'حذاء سهرة أنيق بكعب مريح بارتفاع 7 سم وسوار كاحل مرصع بالكريستال البراق.',
                'Sleek pointed-toe stiletto heels adorned with a delicate crystal ankle strap for evening elegance.'
            ]
        ];

        foreach ($items as $it) {
            $insP->execute($it);
        }
    }

    // Seed Sample Order for Demo Account
    if ((int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn() === 0) {
        $ordItems = json_encode([
            ['name' => 'Champagne Draped Satin Evening Dress', 'size' => 'M', 'qty' => 1, 'price' => 289],
            ['name' => 'Structured Calfskin Top-Handle Bag', 'size' => 'One Size', 'qty' => 1, 'price' => 195]
        ], JSON_UNESCAPED_UNICODE);

        $pdo->prepare("INSERT INTO orders (order_number, user_id, customer_name, customer_phone, shipping_city, shipping_address, payment_method, coupon_used, subtotal, discount_amount, total_amount, items_json, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute(['NICO-7801', $demoUserId, 'سارة العتيبي', '+966 55 910 3344', 'الرياض', 'حي العليا — برج المملكة', 'Apple Pay / Mada', 'NICO25', 484.00, 121.00, 363.00, $ordItems, 'shipped']);
    }

    $defaults = [
        'site_name' => 'NICO — Global Fashion & Editorial Runway Store',
        'slider_interval_ms' => '4000'
    ];
    $setStmt = $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $setStmt->execute([$k, $v]);
    }

} catch (PDOException $e) {
    die("Database Error: " . htmlspecialchars($e->getMessage()));
}

function getSetting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? (string)$val : $default;
}

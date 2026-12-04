<?php
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

$flashMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_product') {
        $pdo->prepare("INSERT INTO products (sku, name_ar, name_en, category, price, old_price, sizes_csv, colors_csv, is_flash_sale, image_main, image_hover, description_ar, description_en) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([
                strtoupper(trim($_POST['sku'])),
                trim($_POST['name_ar']),
                trim($_POST['name_en']),
                trim($_POST['category']),
                (float)$_POST['price'],
                (float)$_POST['old_price'],
                trim($_POST['sizes_csv']),
                trim($_POST['colors_csv']),
                isset($_POST['is_flash_sale']) ? 1 : 0,
                trim($_POST['image_main']),
                trim($_POST['image_hover'] ?: $_POST['image_main']),
                trim($_POST['description_ar']),
                trim($_POST['description_en'])
            ]);
        $flashMsg = 'تمت إضافة القطعة الجديدة إلى متجر NICO بنجاح.';
    }
    if ($action === 'add_coupon') {
        $pdo->prepare("INSERT INTO coupons (code, discount_percent, min_order, label_ar, label_en) VALUES (?, ?, ?, ?, ?)")
            ->execute([
                strtoupper(trim($_POST['code'])),
                (int)$_POST['discount_percent'],
                (float)$_POST['min_order'],
                trim($_POST['label_ar']),
                trim($_POST['label_en'])
            ]);
        $flashMsg = 'تم تفعيل كوبون الخصم الجديد.';
    }
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
$coupons  = $pdo->query("SELECT * FROM coupons ORDER BY id DESC")->fetchAll();
$orders   = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 15")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NICO Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=IBM+Plex+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container-ultra header-inner">
      <div class="brand">
        <strong class="nico-wordmark">NICO ADMIN</strong>
        <small><?= htmlspecialchars($_SESSION['admin_name']) ?></small>
      </div>
      <div class="header-actions">
        <a href="../index.php" target="_blank" class="btn btn-outline btn-sm">معاينة المتجر ↗</a>
        <a href="logout.php" class="btn btn-dark btn-sm">خروج</a>
      </div>
    </div>
  </header>

  <main class="container-ultra" style="padding:2.5rem 1.5rem; display:flex; flex-direction:column; gap:2rem;">
    <?php if ($flashMsg): ?><div class="alert-success"><?= htmlspecialchars($flashMsg) ?></div><?php endif; ?>

    <div class="checkout-split-grid">
      <!-- Add Product -->
      <section class="checkout-panel">
        <h3 style="margin-bottom:1rem;">إضافة قطعة أزياء جديدة للمتجر</h3>
        <form method="POST">
          <input type="hidden" name="action" value="add_product" />
          <div class="form-row-2">
            <div class="form-group"><label>رمز المنتج SKU</label><input type="text" name="sku" dir="ltr" required placeholder="NC-W-505" /></div>
            <div class="form-group"><label>القسم</label><select name="category"><option value="Women">Women</option><option value="Men">Men</option><option value="Dresses">Dresses</option><option value="Accessories">Accessories</option></select></div>
          </div>
          <div class="form-row-2">
            <div class="form-group"><label>الاسم بالعربية</label><input type="text" name="name_ar" required /></div>
            <div class="form-group"><label>Name in English</label><input type="text" name="name_en" dir="ltr" required /></div>
          </div>
          <div class="form-row-2">
            <div class="form-group"><label>السعر الحالي (ر.س)</label><input type="number" name="price" required /></div>
            <div class="form-group"><label>السعر قبل الخصم</label><input type="number" name="old_price" /></div>
          </div>
          <div class="form-row-2">
            <div class="form-group"><label>المقاسات</label><input type="text" name="sizes_csv" dir="ltr" value="XS,S,M,L,XL" /></div>
            <div class="form-group"><label>الألوان</label><input type="text" name="colors_csv" value="أسود,عاجي" /></div>
          </div>
          <div class="form-group"><label>رابط صورة العارضة الرئيسية</label><input type="url" name="image_main" dir="ltr" required placeholder="https://images.unsplash.com/..." /></div>
          <div class="form-group"><label>رابط صورة الزاوية الثانية (Hover)</label><input type="url" name="image_hover" dir="ltr" placeholder="https://images.unsplash.com/..." /></div>
          <div class="form-group"><label>الوصف بالعربية</label><textarea name="description_ar" rows="2"></textarea></div>
          <input type="hidden" name="description_en" value="Luxury runway piece crafted by NICO Atelier." />
          <button type="submit" class="btn btn-dark btn-block">نشر المنتج في المتجر</button>
        </form>
      </section>

      <!-- Add Coupon -->
      <section class="checkout-panel">
        <h3 style="margin-bottom:1rem;">إنشاء كوبون خصم جديد</h3>
        <form method="POST" style="margin-bottom:2rem;">
          <input type="hidden" name="action" value="add_coupon" />
          <div class="form-row-2">
            <div class="form-group"><label>كود الكوبون</label><input type="text" name="code" dir="ltr" required placeholder="NICO40" /></div>
            <div class="form-group"><label>نسبة الخصم %</label><input type="number" name="discount_percent" required value="30" min="5" max="90" /></div>
          </div>
          <div class="form-group"><label>الحد الأدنى للطلب (ر.س)</label><input type="number" name="min_order" value="200" /></div>
          <div class="form-group"><label>وصف الكوبون بالعربية</label><input type="text" name="label_ar" required placeholder="خصم 30% على تشكيلة الموسم" /></div>
          <div class="form-group"><label>Coupon Label (English)</label><input type="text" name="label_en" dir="ltr" required placeholder="30% Off Season Collection" /></div>
          <button type="submit" class="btn btn-dark btn-block">تفعيل الكوبون</button>
        </form>

        <h4>الكوبونات النشطة (<?= count($coupons) ?>)</h4>
        <?php foreach ($coupons as $c): ?>
          <div style="display:flex; justify-content:space-between; padding:0.6rem; border-bottom:1px solid var(--border-light);">
            <strong dir="ltr"><?= htmlspecialchars($c['code']) ?> (<?= (int)$c['discount_percent'] ?>%)</strong>
            <span><?= htmlspecialchars($c['label_ar']) ?></span>
          </div>
        <?php endforeach; ?>
      </section>
    </div>
  </main>
</body>
</html>

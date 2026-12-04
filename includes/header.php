<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';

$toggleLang = $LANG === 'ar' ? 'en' : 'ar';
$toggleLabel = $LANG === 'ar' ? 'English' : 'العربية';
$queryParams = $_GET;
$queryParams['lang'] = $toggleLang;
$langSwitchUrl = $currentPage . '?' . http_build_query($queryParams);
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>" dir="<?= $DIR ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? 'NICO — Global Fashion & Runway Store') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <!-- Top Promotional Coupon Strip (Like SHEIN) -->
  <div class="top-promo-bar">
    <div class="container-ultra promo-bar-flex">
      <span><?= t('شحن مجاني للطلبات فوق 199 ر.س • استخدمي كود الخصم:', 'FREE EXPRESS SHIPPING OVER 199 SAR • USE PROMO CODE:') ?></span>
      <button type="button" class="copy-coupon-pill" data-code="NICO25">
        <strong>NICO25</strong> — <?= t('خصم 25% (انقري للنسخ)', '25% OFF (Click to Copy)') ?>
      </button>
    </div>
  </div>

  <!-- Main Fashion Header -->
  <header class="site-header">
    <div class="container-ultra header-inner">
      <a href="index.php" class="brand">
        <strong class="nico-wordmark">NICO</strong>
        <small><?= t('دار الأزياء العصرية', 'PARIS • MILAN • RIYADH') ?></small>
      </a>

      <nav class="main-nav" id="mainNav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"><?= t('الرئيسية', 'Runway') ?></a>
        <a href="shop.php" class="<?= ($currentPage === 'shop.php' && empty($_GET['cat'])) ? 'active' : '' ?>"><?= t('تسوقي الكل', 'All Fashion') ?></a>
        <a href="shop.php?cat=Women" class="<?= ($_GET['cat'] ?? '') === 'Women' ? 'active' : '' ?>"><?= t('النساء', 'Women') ?></a>
        <a href="shop.php?cat=Men" class="<?= ($_GET['cat'] ?? '') === 'Men' ? 'active' : '' ?>"><?= t('الرجال', 'Men') ?></a>
        <a href="shop.php?cat=Dresses" class="<?= ($_GET['cat'] ?? '') === 'Dresses' ? 'active' : '' ?>"><?= t('فساتين السهرة', 'Dresses') ?></a>
        <a href="shop.php?cat=Accessories" class="<?= ($_GET['cat'] ?? '') === 'Accessories' ? 'active' : '' ?>"><?= t('الحقائب والأحذية', 'Bags & Shoes') ?></a>
        <a href="coupons.php" class="<?= $currentPage === 'coupons.php' ? 'active' : '' ?>" style="color:#d93848; font-weight:700;"><?= t('الكوبونات والعروض', 'Coupons & Ads') ?></a>
      </nav>

      <div class="header-actions">
        <a href="<?= htmlspecialchars($langSwitchUrl) ?>" class="lang-pill">
          <span><?= $toggleLabel ?></span>
        </a>

        <?php if ($isLoggedIn): ?>
          <a href="orders.php" class="vip-user-chip">
            <span><?= htmlspecialchars(mb_substr($userName, 0, 16)) ?></span>
          </a>
          <a href="api/auth.php?action=logout" class="btn btn-outline btn-xs"><?= t('خروج', 'Logout') ?></a>
        <?php else: ?>
          <a href="login.php?demo=1" class="btn btn-rose-soft btn-sm"><?= t('حساب VIP تجريبي', 'Demo VIP') ?></a>
          <a href="login.php" class="btn btn-dark btn-sm"><?= t('دخول', 'Sign In') ?></a>
        <?php endif; ?>

        <button type="button" class="bag-trigger-btn" id="openBagDrawerBtn" aria-label="Shopping Bag">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
          </svg>
          <span class="bag-badge" id="headerBagCount">0</span>
        </button>

        <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('مركز الكوبونات والإعلانات | NICO', 'Coupons & Campaigns | NICO');
$coupons = $pdo->query("SELECT * FROM coupons WHERE is_active = 1 ORDER BY discount_percent ASC")->fetchAll();
$banners = $pdo->query("SELECT * FROM promo_banners WHERE is_active = 1 ORDER BY id ASC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="shop-section">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker">NICO REWARDS &amp; ADS</span>
        <h1><?= t('مركز الكوبونات والحملات الإعلانية الحصرية', 'Exclusive Promo Coupons & Editorial Campaigns') ?></h1>
      </div>
    </div>

    <!-- Ticket-Style Coupons Grid -->
    <div class="coupons-grid-3" style="margin-bottom:3rem;">
      <?php foreach ($coupons as $cp): ?>
        <div class="coupon-ticket-card">
          <div class="ticket-left">
            <strong><?= (int)$cp['discount_percent'] ?>%</strong>
            <span>OFF</span>
          </div>
          <div class="ticket-right">
            <h4><?= htmlspecialchars($LANG === 'en' ? $cp['label_en'] : $cp['label_ar']) ?></h4>
            <small><?= t('الحد الأدنى للطلب:', 'Min. Order:') ?> <?= number_format((float)$cp['min_order'], 0) ?> <?= t('ر.س', 'SAR') ?></small>
            <button type="button" class="btn btn-dark btn-xs copy-coupon-pill" data-code="<?= htmlspecialchars($cp['code']) ?>" style="margin-top:0.65rem;">
              <?= t('انسخي الكود:', 'Copy:') ?> <strong><?= htmlspecialchars($cp['code']) ?></strong>
            </button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Editorial Ad Banners -->
    <div class="ads-grid-2">
      <?php foreach ($banners as $ad): ?>
        <div class="promo-ad-banner">
          <img src="<?= htmlspecialchars($ad['image_url']) ?>" alt="" class="ad-bg-img" />
          <div class="ad-overlay"></div>
          <div class="ad-content">
            <h3><?= htmlspecialchars($LANG === 'en' ? $ad['title_en'] : $ad['title_ar']) ?></h3>
            <p><?= htmlspecialchars($LANG === 'en' ? $ad['subtitle_en'] : $ad['subtitle_ar']) ?></p>
            <a href="<?= htmlspecialchars($ad['link_url']) ?>" class="btn btn-light btn-sm"><?= t('تسوقي العرض الآن', 'Shop Campaign') ?></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('NICO | متجر الأزياء العصرية وإطلالات العارضين والعارضات', 'NICO | Editorial Fashion & Runway Store');
$sliderInterval = (int)getSetting($pdo, 'slider_interval_ms', '4000');

$slides = $pdo->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC, id DESC")->fetchAll();
$banners = $pdo->query("SELECT * FROM promo_banners WHERE is_active = 1 ORDER BY id ASC")->fetchAll();
$flashProducts = $pdo->query("SELECT * FROM products WHERE is_flash_sale = 1 ORDER BY id ASC LIMIT 4")->fetchAll();
$allProducts = $pdo->query("SELECT * FROM products ORDER BY sold_count DESC LIMIT 8")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. 11-SLIDE AUTO-ROTATING EDITORIAL MODEL & RUNWAY HERO (Zero Arrows — Clean Line Dots) -->
<section class="nico-hero-section" id="intro-slider" data-interval="<?= $sliderInterval ?>">
  <div class="hero-stage" id="heroCarousel">
    <?php foreach ($slides as $idx => $slide):
      $sTitle = $LANG === 'en' ? $slide['title_en'] : $slide['title_ar'];
      $sSub   = $LANG === 'en' ? $slide['subtitle_en'] : $slide['subtitle_ar'];
      $sBadge = $LANG === 'en' ? $slide['badge_en'] : $slide['badge_ar'];
      $sBtn   = $LANG === 'en' ? $slide['btn_en'] : $slide['btn_ar'];
    ?>
      <div class="carousel-slide <?= $idx === 0 ? 'active' : '' ?>" data-index="<?= $idx ?>">
        <img src="<?= htmlspecialchars($slide['image_path']) ?>" alt="<?= htmlspecialchars($sTitle) ?>" class="slide-bg-image" />
        <div class="editorial-scrim"></div>
        <div class="hero-text-layer">
          <div class="container-ultra">
            <div class="hero-copy-card">
              <span class="season-kicker"><?= htmlspecialchars($sBadge) ?> • 0<?= $idx + 1 ?>/<?= count($slides) ?></span>
              <h1><?= htmlspecialchars($sTitle) ?></h1>
              <p><?= htmlspecialchars($sSub) ?></p>
              <div class="hero-btn-row">
                <a href="<?= htmlspecialchars($slide['button_link'] ?: 'shop.php') ?>" class="btn btn-light btn-lg">
                  <?= htmlspecialchars($sBtn) ?>
                </a>
                <a href="coupons.php" class="btn btn-glass btn-lg">
                  <?= t('احصلي على كوبونات الخصم', 'Claim Discount Coupons') ?>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <!-- Clean Minimalist Line Dots Only (Zero Arrows) -->
    <div class="hero-line-dots" id="heroDots">
      <?php foreach ($slides as $idx => $s): ?>
        <button type="button" class="line-dot <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 2. CAMPAIGN & COUPON AD BANNERS (SHEIN-Style Editorial Ad Strips) -->
<section class="ads-strip-section">
  <div class="container-ultra">
    <div class="ads-grid-2">
      <?php foreach ($banners as $ad):
        $adTitle = $LANG === 'en' ? $ad['title_en'] : $ad['title_ar'];
        $adSub   = $LANG === 'en' ? $ad['subtitle_en'] : $ad['subtitle_ar'];
      ?>
        <div class="promo-ad-banner">
          <img src="<?= htmlspecialchars($ad['image_url']) ?>" alt="" class="ad-bg-img" />
          <div class="ad-overlay"></div>
          <div class="ad-content">
            <span class="ad-tag"><?= t('حملة إعلانية حصرية', 'EXCLUSIVE CAMPAIGN') ?></span>
            <h3><?= htmlspecialchars($adTitle) ?></h3>
            <p><?= htmlspecialchars($adSub) ?></p>
            <div class="ad-actions">
              <button type="button" class="btn btn-light btn-sm copy-coupon-pill" data-code="<?= htmlspecialchars($ad['coupon_code']) ?>">
                <?= t('انسخي الكود:', 'Copy Code:') ?> <strong><?= htmlspecialchars($ad['coupon_code']) ?></strong>
              </button>
              <a href="<?= htmlspecialchars($ad['link_url']) ?>" class="btn btn-glass btn-sm">
                <?= t('تسوقي الآن', 'Shop Now') ?>
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3. FLASH SALE SECTION WITH LIVE COUNTDOWN TIMER -->
<section class="shop-section bg-warm-sand">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
        <h2 style="margin:0;">⚡ <?= t('عروض الفلاش السريعة (Flash Sale)', 'FLASH SALE — LIMITED TIME') ?></h2>
        <div class="flash-timer-box" id="flashCountdown" dir="ltr">05 : 42 : 18</div>
      </div>
      <a href="shop.php?flash=1" class="btn btn-outline"><?= t('عرض جميع العروض', 'View All Flash Deals') ?></a>
    </div>

    <div class="products-grid-4">
      <?php foreach ($flashProducts as $p):
        $pName = $LANG === 'en' ? $p['name_en'] : $p['name_ar'];
        $discPct = $p['old_price'] > $p['price'] ? round((($p['old_price'] - $p['price']) / $p['old_price']) * 100) : 0;
      ?>
        <article class="fashion-card">
          <div class="fashion-img-wrap">
            <a href="product.php?id=<?= (int)$p['id'] ?>">
              <img src="<?= htmlspecialchars($p['image_main']) ?>" alt="<?= htmlspecialchars($pName) ?>" class="img-main" loading="lazy" />
              <img src="<?= htmlspecialchars($p['image_hover']) ?>" alt="<?= htmlspecialchars($pName) ?>" class="img-hover" loading="lazy" />
            </a>
            <?php if ($discPct > 0): ?>
              <span class="discount-badge" dir="ltr">-<?= $discPct ?>%</span>
            <?php endif; ?>
            <button type="button"
                    class="quick-add-btn add-to-bag-btn"
                    data-id="<?= (int)$p['id'] ?>"
                    data-name="<?= htmlspecialchars($pName) ?>"
                    data-price="<?= (float)$p['price'] ?>"
                    data-image="<?= htmlspecialchars($p['image_main']) ?>"
                    data-size="M">
              + <?= t('إضافة سريعة (M)', 'Quick Add (M)') ?>
            </button>
          </div>
          <div class="fashion-body">
            <div class="fashion-cat-row">
              <span><?= htmlspecialchars($p['category']) ?></span>
              <span>★ <?= number_format((float)$p['rating'], 1) ?> (<?= (int)$p['sold_count'] ?>)</span>
            </div>
            <h3><a href="product.php?id=<?= (int)$p['id'] ?>"><?= htmlspecialchars($pName) ?></a></h3>
            <div class="price-line">
              <strong><?= number_format((float)$p['price'], 0) ?> <?= t('ر.س', 'SAR') ?></strong>
              <?php if ($p['old_price']): ?>
                <del><?= number_format((float)$p['old_price'], 0) ?> <?= t('ر.س', 'SAR') ?></del>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. BESTSELLING RUNWAY LOOKBOOK (8 ITEMS) -->
<section class="shop-section">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('الأكثر مبيعاً في NICO', 'TRENDING ON THE RUNWAY') ?></span>
        <h2><?= t('إطلالات العارضين والعارضات المختارة', 'Curated Model Looks & Bestsellers') ?></h2>
      </div>
      <a href="shop.php" class="btn btn-dark"><?= t('تصفحي المتجر بالكامل', 'Explore Full Catalog') ?></a>
    </div>

    <div class="products-grid-4">
      <?php foreach ($allProducts as $p):
        $pName = $LANG === 'en' ? $p['name_en'] : $p['name_ar'];
        $discPct = $p['old_price'] > $p['price'] ? round((($p['old_price'] - $p['price']) / $p['old_price']) * 100) : 0;
      ?>
        <article class="fashion-card">
          <div class="fashion-img-wrap">
            <a href="product.php?id=<?= (int)$p['id'] ?>">
              <img src="<?= htmlspecialchars($p['image_main']) ?>" alt="<?= htmlspecialchars($pName) ?>" class="img-main" loading="lazy" />
              <img src="<?= htmlspecialchars($p['image_hover']) ?>" alt="<?= htmlspecialchars($pName) ?>" class="img-hover" loading="lazy" />
            </a>
            <?php if ($discPct > 0): ?>
              <span class="discount-badge" dir="ltr">-<?= $discPct ?>%</span>
            <?php endif; ?>
            <button type="button"
                    class="quick-add-btn add-to-bag-btn"
                    data-id="<?= (int)$p['id'] ?>"
                    data-name="<?= htmlspecialchars($pName) ?>"
                    data-price="<?= (float)$p['price'] ?>"
                    data-image="<?= htmlspecialchars($p['image_main']) ?>"
                    data-size="M">
              + <?= t('أضيفي للحقيبة', 'Add to Bag') ?>
            </button>
          </div>
          <div class="fashion-body">
            <div class="fashion-cat-row">
              <span><?= htmlspecialchars($p['category']) ?></span>
              <span>★ <?= number_format((float)$p['rating'], 1) ?></span>
            </div>
            <h3><a href="product.php?id=<?= (int)$p['id'] ?>"><?= htmlspecialchars($pName) ?></a></h3>
            <div class="price-line">
              <strong><?= number_format((float)$p['price'], 0) ?> <?= t('ر.س', 'SAR') ?></strong>
              <?php if ($p['old_price']): ?>
                <del><?= number_format((float)$p['old_price'], 0) ?> <?= t('ر.س', 'SAR') ?></del>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

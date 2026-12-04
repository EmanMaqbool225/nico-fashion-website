<?php
require_once __DIR__ . '/config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$prod = $stmt->fetch();
if (!$prod) {
    $prod = $pdo->query("SELECT * FROM products ORDER BY id ASC LIMIT 1")->fetch();
}

$pName = $LANG === 'en' ? $prod['name_en'] : $prod['name_ar'];
$pDesc = $LANG === 'en' ? $prod['description_en'] : $prod['description_ar'];
$sizes = explode(',', $prod['sizes_csv']);
$colors = explode(',', $prod['colors_csv']);

$pageTitle = $pName . ' | NICO';
require_once __DIR__ . '/includes/header.php';
?>

<main class="shop-section">
  <div class="container-ultra">
    <div class="product-detail-grid">
      <!-- Dual Model Photos Gallery -->
      <div class="product-gallery-2">
        <img src="<?= htmlspecialchars($prod['image_main']) ?>" alt="<?= htmlspecialchars($pName) ?>" />
        <img src="<?= htmlspecialchars($prod['image_hover']) ?>" alt="<?= htmlspecialchars($pName) ?>" />
      </div>

      <!-- Product Info, Size & Color Selector -->
      <div class="product-info-panel">
        <div class="fashion-cat-row" style="margin-bottom:0.5rem;">
          <span dir="ltr"><?= htmlspecialchars($prod['sku']) ?> • <?= htmlspecialchars($prod['category']) ?></span>
          <span>★ <?= number_format((float)$prod['rating'], 1) ?> (<?= (int)$prod['sold_count'] ?> <?= t('مبيعات', 'sold') ?>)</span>
        </div>

        <h1 style="font-size:2rem; margin-bottom:0.75rem;"><?= htmlspecialchars($pName) ?></h1>

        <div class="price-line" style="font-size:1.5rem; margin-bottom:1.25rem;">
          <strong><?= number_format((float)$prod['price'], 0) ?> <?= t('ر.س', 'SAR') ?></strong>
          <?php if ($prod['old_price']): ?>
            <del style="font-size:1rem;"><?= number_format((float)$prod['old_price'], 0) ?> <?= t('ر.س', 'SAR') ?></del>
          <?php endif; ?>
        </div>

        <p style="line-height:1.8; margin-bottom:1.5rem;"><?= htmlspecialchars($pDesc) ?></p>

        <div class="form-group">
          <label><?= t('اختاري اللون:', 'Select Color:') ?></label>
          <div class="size-pills-row" id="colorSelectorRow">
            <?php foreach ($colors as $idx => $col): ?>
              <button type="button" class="size-pill <?= $idx === 0 ? 'active' : '' ?>" data-val="<?= htmlspecialchars(trim($col)) ?>">
                <?= htmlspecialchars(trim($col)) ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="form-group">
          <label><?= t('اختاري المقاس:', 'Select Size:') ?></label>
          <div class="size-pills-row" id="sizeSelectorRow">
            <?php foreach ($sizes as $idx => $sz): ?>
              <button type="button" class="size-pill <?= $idx === 1 ? 'active' : '' ?>" data-val="<?= htmlspecialchars(trim($sz)) ?>">
                <?= htmlspecialchars(trim($sz)) ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <button type="button"
                id="detailAddToBagBtn"
                class="btn btn-dark btn-block btn-lg"
                style="margin-top:1.25rem;"
                data-id="<?= (int)$prod['id'] ?>"
                data-name="<?= htmlspecialchars($pName) ?>"
                data-price="<?= (float)$prod['price'] ?>"
                data-image="<?= htmlspecialchars($prod['image_main']) ?>">
          <?= t('أضيفي إلى حقيبة التسوق', 'Add to Shopping Bag') ?>
        </button>

        <div class="coupon-hint-card">
          <strong>🎁 <?= t('كوبون خصم متاح:', 'Available Promo Code:') ?> NICO25</strong>
          <span><?= t('احصلي على خصم 25% إضافي عند إتمام الدفع', 'Get an extra 25% off at checkout') ?></span>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

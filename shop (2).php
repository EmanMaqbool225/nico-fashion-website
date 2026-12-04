<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('تسوقي الأزياء | NICO Fashion', 'Shop Collection | NICO Fashion');

$cat = $_GET['cat'] ?? '';
$flash = isset($_GET['flash']) ? 1 : 0;
$q = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
if ($cat !== '') {
    $sql .= " AND category = ?";
    $params[] = $cat;
}
if ($flash === 1) {
    $sql .= " AND is_flash_sale = 1";
}
if ($q !== '') {
    $sql .= " AND (name_ar LIKE ? OR name_en LIKE ?)";
    $like = "%$q%";
    $params[] = $like; $params[] = $like;
}
$sql .= " ORDER BY id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<main class="shop-section">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker">NICO CATALOG</span>
        <h1><?= $cat !== '' ? htmlspecialchars($cat) : t('جميع الأزياء والإطلالات', 'All Runway Collections') ?> (<?= count($products) ?>)</h1>
      </div>
      <form method="GET" style="display:flex; gap:0.6rem; flex-wrap:wrap;">
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="<?= t('ابحثي عن فستان، معطف، حقيبة...', 'Search dresses, blazers, bags...') ?>" style="width:260px;" />
        <button type="submit" class="btn btn-dark btn-sm"><?= t('بحث', 'Search') ?></button>
      </form>
    </div>

    <div class="products-grid-4">
      <?php foreach ($products as $p):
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
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('طلباتي وتتبع الشحن | NICO', 'My Orders & Tracking | NICO');
$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 20")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="shop-section">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker">NICO ORDER TRACKING</span>
        <h1><?= t('سجل طلباتي وحالة التوصيل', 'My Fashion Orders') ?> (<?= count($orders) ?>)</h1>
      </div>
      <a href="shop.php" class="btn btn-dark"><?= t('متابعة التسوق', 'Continue Shopping') ?></a>
    </div>

    <div class="checkout-panel">
      <div class="table-responsive">
        <table class="nico-table">
          <thead>
            <tr>
              <th><?= t('رقم الطلب', 'Order #') ?></th>
              <th><?= t('العميل والمدينة', 'Customer & City') ?></th>
              <th><?= t('طريقة الدفع', 'Payment') ?></th>
              <th><?= t('الكوبون', 'Coupon') ?></th>
              <th><?= t('الإجمالي المدفوع', 'Total Paid') ?></th>
              <th><?= t('حالة الشحن', 'Status') ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td dir="ltr"><strong><?= htmlspecialchars($o['order_number']) ?></strong></td>
                <td><?= htmlspecialchars($o['customer_name']) ?> (<?= htmlspecialchars($o['shipping_city']) ?>)</td>
                <td><?= htmlspecialchars($o['payment_method']) ?></td>
                <td dir="ltr"><?= htmlspecialchars($o['coupon_used'] ?: '—') ?></td>
                <td><strong><?= number_format((float)$o['total_amount'], 0) ?> <?= t('ر.س', 'SAR') ?></strong></td>
                <td><span class="status-pill"><?= strtoupper(htmlspecialchars($o['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

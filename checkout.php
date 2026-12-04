<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('إتمام الطلب والدفع الآمن | NICO', 'Secure Checkout & Payment | NICO');
$guestName = $_SESSION['user_name'] ?? '';
$guestPhone = $_SESSION['user_phone'] ?? '';
require_once __DIR__ . '/includes/header.php';
?>

<main class="shop-section">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker">NICO EXPRESS CHECKOUT</span>
        <h1><?= t('إتمام الطلب، تطبيق الكوبون، واختيار طريقة الدفع', 'Shipping, Promo Coupon & Payment Method') ?></h1>
      </div>
    </div>

    <div class="checkout-split-grid">
      <!-- Shipping & Payment Form -->
      <div class="checkout-panel">
        <form id="nicoCheckoutForm">
          <h3 style="margin-bottom:1rem;">1. <?= t('بيانات التوصيل والشحن', 'Shipping Information') ?></h3>
          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('الاسم الكامل', 'Full Name') ?> *</label>
              <input type="text" id="chkName" value="<?= htmlspecialchars($guestName) ?>" required />
            </div>
            <div class="form-group">
              <label><?= t('رقم الجوال', 'Phone Number') ?> *</label>
              <input type="text" id="chkPhone" value="<?= htmlspecialchars($guestPhone) ?>" dir="ltr" required placeholder="05XXXXXXXX" />
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('المدينة', 'City') ?> *</label>
              <select id="chkCity">
                <option value="الرياض / Riyadh">الرياض / Riyadh</option>
                <option value="جدة / Jeddah">جدة / Jeddah</option>
                <option value="دبي / Dubai">دبي / Dubai</option>
                <option value="صنعاء / Sana'a">صنعاء / Sana'a</option>
                <option value="الكويت / Kuwait">الكويت / Kuwait</option>
              </select>
            </div>
            <div class="form-group">
              <label><?= t('العنوان التفصيلي', 'Street Address') ?> *</label>
              <input type="text" id="chkAddress" required placeholder="<?= t('الحي، الشارع، رقم المبنى...', 'District, Street, Building...') ?>" />
            </div>
          </div>

          <h3 style="margin:1.5rem 0 1rem;">2. <?= t('اختر طريقة الدفع المفضلة', 'Select Payment Gateway') ?></h3>
          <div class="payment-methods-grid">
            <label class="pay-option">
              <input type="radio" name="payment_method" value="Mada / Apple Pay" checked />
              <div>
                <strong>Mada / Apple Pay</strong>
                <small><?= t('دفع فوري آمن بضغطة واحدة', 'Instant encrypted tap payment') ?></small>
              </div>
            </label>
            <label class="pay-option">
              <input type="radio" name="payment_method" value="Visa / Mastercard" />
              <div>
                <strong>Visa / Mastercard</strong>
                <small><?= t('البطاقات الائتمانية الدولية', 'Global credit & debit cards') ?></small>
              </div>
            </label>
            <label class="pay-option">
              <input type="radio" name="payment_method" value="Tabby / Tamara (4 Installments)" />
              <div>
                <strong>Tabby / Tamara</strong>
                <small><?= t('قسّطيها على 4 دفعات بدون فوائد', 'Split in 4 interest-free payments') ?></small>
              </div>
            </label>
            <label class="pay-option">
              <input type="radio" name="payment_method" value="Cash on Delivery (COD)" />
              <div>
                <strong><?= t('الدفع عند الاستلام (COD)', 'Cash on Delivery') ?></strong>
                <small><?= t('ادفعي نقداً عند وصول المندوب', 'Pay upon doorstep delivery') ?></small>
              </div>
            </label>
          </div>

          <button type="submit" class="btn btn-dark btn-block btn-lg" style="margin-top:1.5rem;">
            <?= t('تأكيد الطلب وإتمام الدفع الآن', 'Place Order & Complete Payment') ?>
          </button>
        </form>
      </div>

      <!-- Order Summary & Coupon Applier -->
      <div class="checkout-panel">
        <h3 style="margin-bottom:1rem;"><?= t('ملخص الحقيبة وكوبون الخصم', 'Order Summary & Promo Code') ?></h3>
        <div id="checkoutItemsSummary" style="margin-bottom:1.25rem;"></div>

        <!-- Coupon Box -->
        <div class="coupon-apply-box">
          <input type="text" id="chkCouponInput" placeholder="<?= t('أدخلي كود الخصم (مثل NICO25)', 'Enter coupon (e.g. NICO25)') ?>" dir="ltr" />
          <button type="button" id="applyCouponBtn" class="btn btn-dark btn-sm"><?= t('تطبيق', 'Apply') ?></button>
        </div>
        <div id="couponFeedbackMsg" style="font-size:0.84rem; margin-bottom:1rem;"></div>

        <div class="totals-breakdown">
          <div><span><?= t('المجموع الفرعي:', 'Subtotal:') ?></span><strong id="chkSubtotal">0 ر.س</strong></div>
          <div style="color:#d93848;"><span><?= t('خصم الكوبون:', 'Coupon Discount:') ?></span><strong id="chkDiscount">-0 ر.س</strong></div>
          <div><span><?= t('الشحن السريع:', 'Express Shipping:') ?></span><strong style="color:#10b981;"><?= t('مجاني', 'FREE') ?></strong></div>
          <div class="grand-total-row"><span><?= t('الإجمالي النهائي:', 'Total Payable:') ?></span><strong id="chkGrandTotal">0 ر.س</strong></div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

  <footer class="site-footer">
    <div class="container-ultra footer-inner">
      <div class="footer-brand">
        <strong class="nico-wordmark" style="font-size:2rem; color:#fff;">NICO</strong>
        <p><?= t('وجهتك العالمية للأزياء العصرية، إطلالات العارضين والعارضات، كوبونات الخصم الحصرية، وخيارات الدفع المتعددة.', 'Global fashion destination curating runway-inspired apparel, exclusive coupon campaigns, and seamless multi-gateway checkout.') ?></p>
        <div class="payment-badges-row">
          <span>MADA</span>
          <span>APPLE PAY</span>
          <span>VISA</span>
          <span>MASTERCARD</span>
          <span>TABBY</span>
          <span>TAMARA</span>
        </div>
      </div>
      <div class="footer-links">
        <div>
          <h4><?= t('أقسام المتجر', 'Categories') ?></h4>
          <a href="shop.php?cat=Women"><?= t('الأزياء النسائية', 'Women Fashion') ?></a>
          <a href="shop.php?cat=Men"><?= t('الأزياء الرجالية', 'Menswear Studio') ?></a>
          <a href="shop.php?cat=Dresses"><?= t('فساتين السهرة', 'Evening Dresses') ?></a>
          <a href="shop.php?cat=Accessories"><?= t('الحقائب والأحذية', 'Bags & Footwear') ?></a>
        </div>
        <div>
          <h4><?= t('العروض وخدمة العملاء', 'Offers & Orders') ?></h4>
          <a href="coupons.php"><?= t('مركز الكوبونات والإعلانات', 'Coupon & Ad Center') ?></a>
          <a href="checkout.php"><?= t('إتمام الطلب والدفع', 'Secure Checkout') ?></a>
          <a href="orders.php"><?= t('تتبع طلباتي', 'My Orders History') ?></a>
          <a href="login.php?demo=1"><?= t('دخول سريع بحساب VIP تجريبي', 'One-Click VIP Demo') ?></a>
        </div>
      </div>
    </div>
    <div class="container-ultra footer-bottom">
      <p>© 2026 NICO Global Fashion Group. <?= t('جميع الحقوق محفوظة.', 'All rights reserved.') ?></p>
    </div>
  </footer>

  <!-- Slide-Over Shopping Bag Drawer -->
  <aside class="bag-drawer" id="bagDrawer" aria-hidden="true">
    <div class="drawer-backdrop" id="bagBackdrop"></div>
    <div class="drawer-panel">
      <div class="drawer-header">
        <h3><?= t('حقيبة التسوق', 'Shopping Bag') ?> (<span id="drawerBagCount">0</span>)</h3>
        <button type="button" class="close-drawer" id="closeBagBtn">×</button>
      </div>
      <div class="drawer-body" id="bagItemsContainer">
        <p class="empty-bag-msg"><?= t('حقيبة التسوق فارغة حالياً.', 'Your NICO shopping bag is currently empty.') ?></p>
      </div>
      <div class="drawer-footer">
        <div class="bag-subtotal-row">
          <span><?= t('المجموع الفرعي', 'Subtotal') ?></span>
          <strong id="bagSubtotalDisplay">0 ر.س</strong>
        </div>
        <a href="checkout.php" class="btn btn-dark btn-block btn-lg">
          <?= t('متابعة الدفع واستخدام الكوبون', 'Proceed to Checkout & Coupons') ?>
        </a>
      </div>
    </div>
  </aside>

  <div class="toast" id="toastNotification" role="status" aria-live="polite"></div>
  <script>
    window.APP_LANG = <?= json_encode($LANG) ?>;
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>

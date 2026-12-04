<?php
require_once __DIR__ . '/config/db.php';

if (isset($_GET['demo']) && $_GET['demo'] == '1') {
    $stmt = $pdo->prepare("SELECT id, full_name, phone FROM users WHERE email = ?");
    $stmt->execute(['sara@nico-fashion.io']);
    $u = $stmt->fetch();
    if ($u) {
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['user_name'] = $u['full_name'];
        $_SESSION['user_phone'] = $u['phone'];
        header('Location: orders.php');
        exit;
    }
}

$pageTitle = t('تسجيل الدخول | NICO', 'Sign In | NICO');
require_once __DIR__ . '/includes/header.php';
?>

<main class="shop-section" style="display:grid; place-items:center;">
  <div class="checkout-panel" style="width:100%; max-width:440px;">
    <div style="text-align:center; margin-bottom:1.5rem;">
      <strong class="nico-wordmark" style="font-size:2rem;">NICO</strong>
      <h2><?= t('مرحباً بكِ في نادي NICO VIP', 'Welcome to NICO VIP Club') ?></h2>
      <p><?= t('ادخلي بضغطة زر عبر حساب VIP تجريبي جاهز مشحون بـ 1,850 نقطة', 'Launch instantly with our pre-loaded VIP Demo Shopper account') ?></p>
      <a href="login.php?demo=1" class="btn btn-rose-soft btn-block btn-lg" style="margin-top:0.75rem;">
        <?= t('دخول فوري بحساب VIP تجريبي', 'One-Click VIP Demo Login') ?>
      </a>
    </div>

    <div class="divider-line"><span><?= t('أو عبر البريد الإلكتروني', 'or continue with email') ?></span></div>

    <form id="userLoginForm">
      <div class="form-group">
        <label><?= t('البريد الإلكتروني', 'Email') ?></label>
        <input type="email" name="email" dir="ltr" value="sara@nico-fashion.io" required />
      </div>
      <div class="form-group">
        <label><?= t('كلمة المرور', 'Password') ?></label>
        <input type="password" name="password" dir="ltr" value="demo1234" required />
      </div>
      <button type="submit" class="btn btn-dark btn-block btn-lg"><?= t('تسجيل الدخول', 'Sign In') ?></button>
    </form>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

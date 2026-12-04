<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$action = $input['action'] ?? '';
$userId = $_SESSION['user_id'] ?? null;

if ($action === 'validate_coupon') {
    $code = strtoupper(trim($input['code'] ?? ''));
    $subtotal = (float)($input['subtotal'] ?? 0);

    $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1");
    $stmt->execute([$code]);
    $cp = $stmt->fetch();

    if (!$cp) {
        echo json_encode(['success' => false, 'message' => 'كود الكوبون غير صالح أو منتهي.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($subtotal < (float)$cp['min_order']) {
        echo json_encode(['success' => false, 'message' => "الحد الأدنى لتطبيق هذا الكوبون هو {$cp['min_order']} ر.س."], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode([
        'success' => true,
        'code' => $cp['code'],
        'discount_percent' => (int)$cp['discount_percent']
    ]);
    exit;
}

if ($action === 'place_order') {
    $name     = trim($input['customer_name'] ?? '');
    $phone    = trim($input['customer_phone'] ?? '');
    $city     = trim($input['shipping_city'] ?? '');
    $address  = trim($input['shipping_address'] ?? '');
    $payment  = trim($input['payment_method'] ?? 'Mada / Apple Pay');
    $coupon   = strtoupper(trim($input['coupon_used'] ?? ''));
    $subtotal = (float)($input['subtotal'] ?? 0);
    $discount = (float)($input['discount_amount'] ?? 0);
    $total    = (float)($input['total_amount'] ?? 0);
    $items    = $input['items'] ?? [];

    if ($name === '' || $phone === '' || $address === '' || count($items) === 0) {
        echo json_encode(['success' => false, 'message' => 'يرجى تعبئة بيانات الشحن والتأكد من وجود منتجات في الحقيبة.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $orderNum = 'NICO-' . random_int(7810, 9999);
    $ins = $pdo->prepare("
        INSERT INTO orders (order_number, user_id, customer_name, customer_phone, shipping_city, shipping_address, payment_method, coupon_used, subtotal, discount_amount, total_amount, items_json, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')
    ");
    $ins->execute([$orderNum, $userId, $name, $phone, $city, $address, $payment, $coupon, $subtotal, $discount, $total, json_encode($items, JSON_UNESCAPED_UNICODE)]);

    echo json_encode(['success' => true, 'order_number' => $orderNum]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);

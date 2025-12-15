<?php
// process_order.php
require_once __DIR__ . '/includes/db.php';

function back_to_order(string $qs=''): never {
  // เปลี่ยนชื่อไฟล์ตรงนี้ถ้าหน้าฟอร์มเป็น .php
  $url = BASE_URL . 'order.html' . ($qs ? (str_starts_with($qs,'?') ? $qs : '?'.$qs) : '');
  header('Location: '.$url);
  exit;
}

function go_home(string $qs=''): never {
  // เปลี่ยนชื่อไฟล์ตรงนี้ถ้า home เป็น index.php
  $url = BASE_URL . 'index.html' . ($qs ? (str_starts_with($qs,'?') ? $qs : '?'.$qs) : '');
  header('Location: '.$url);
  exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
  back_to_order('?success=0&msg='.rawurlencode('Invalid request'));
}

// ===== CSRF (ทำงานต่อเมื่อฟอร์มมี <input name="csrf"> เท่านั้น) =====
if (isset($_POST['csrf'])) {
  if (!function_exists('verify_csrf') || !verify_csrf($_POST['csrf'])) {
    back_to_order('?success=0&msg='.rawurlencode('Invalid CSRF token'));
  }
}

// ===== รับ/ตรวจข้อมูล =====
$name      = trim($_POST['customer_name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$product   = trim($_POST['product_name'] ?? '');
$quantity  = (int)($_POST['quantity'] ?? 0);
$price_raw = (string)($_POST['price'] ?? '');

// รองรับ price ที่มี , หรือช่องว่าง
$price_str = str_replace([',',' '], ['.',''], $price_raw);
$price     = (float)$price_str;

$errors = [];
if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 255)         $errors[] = 'Invalid name';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255)   $errors[] = 'Invalid email';
if ($product === '' || mb_strlen($product) < 2 || mb_strlen($product) > 255) $errors[] = 'Invalid product';
if ($quantity <= 0)                                                          $errors[] = 'Invalid quantity';
if (!is_numeric($price_str) || $price <= 0)                                  $errors[] = 'Invalid price';

if ($errors) {
  back_to_order('?success=0&msg='.rawurlencode(implode(', ', $errors)));
}

$total = $quantity * $price;

// ===== บันทึกฐานข้อมูล =====
try {
  // ตารางต้องมีคอลัมน์: customer_name, email, product_name, quantity, price, total_price
  // ถ้ามี generated column total_price ใน DB แล้ว จะใส่คอลัมน์นี้ออกจาก INSERT ก็ได้
  $sql = "INSERT INTO orders (customer_name, email, product_name, quantity, price, total_price)
          VALUES (?,?,?,?,?,?)";
  $stmt = db()->prepare($sql);
  $stmt->execute([
    $name,
    mb_strtolower($email),
    $product,
    $quantity,
    $price,
    $total
  ]);

  // สำเร็จ → กลับหน้าแรก
  go_home('?success=1');

} catch (Throwable $e) {
  $msg = APP_DEBUG ? ('DB error: '.$e->getMessage()) : 'Database error';
  back_to_order('?success=0&msg='.rawurlencode($msg));
}

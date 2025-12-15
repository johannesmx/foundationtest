<?php
// csrf.php — คืน CSRF token แบบ JSON
// เรียกจากหน้าฟอร์ม (.html) เพื่อดึง token มาใส่ hidden input
session_start();

// สร้าง token ถ้ายังไม่มี
if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// ป้องกัน cache และตั้ง content-type
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

echo json_encode(['token' => $_SESSION['csrf']]);

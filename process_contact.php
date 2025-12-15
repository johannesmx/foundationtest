<?php
// process_contact.php
require_once __DIR__.'/includes/db.php';

function back_to_form(string $qs=''): never {
  $url = BASE_URL . 'contact.html' . ($qs ? (str_starts_with($qs,'?') ? $qs : '?'.$qs) : '');
  header('Location: '.$url);
  exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
  back_to_form('?success=0&msg='.rawurlencode('Invalid request'));
}

// ===== CSRF (ถ้าคุณใส่ <input name="csrf"> ไว้ในฟอร์มเท่านั้น) =====
if (isset($_POST['csrf'])) {
  if (!verify_csrf($_POST['csrf'])) {
    back_to_form('?success=0&msg='.rawurlencode('Invalid CSRF token'));
  }
}

$name    = trim($_POST['name']    ?? '');
$email   = trim($_POST['email']   ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];
if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 255) $errors[] = 'Invalid name';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) $errors[] = 'Invalid email';
if ($subject === '' || mb_strlen($subject) < 2 || mb_strlen($subject) > 255) $errors[] = 'Invalid subject';
if ($message === '' || mb_strlen($message) < 5) $errors[] = 'Invalid message';

if ($errors) {
  back_to_form('?success=0&msg='.rawurlencode(implode(', ', $errors)));
}

try {
  $stmt = db()->prepare("INSERT INTO contact_us (name,email,subject,message) VALUES (?,?,?,?)");
  $stmt->execute([$name, mb_strtolower($email), $subject, $message]);
  back_to_form('?success=1');
} catch (Throwable $e) {
  $msg = APP_DEBUG ? ('DB error: '.$e->getMessage()) : 'Database error';
  back_to_form('?success=0&msg='.rawurlencode($msg));
}

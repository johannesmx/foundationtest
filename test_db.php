<?php
// ---------- ปรับค่าตามเครื่อง ----------
$DB_HOST = '127.0.0.1';   // ลองสลับกับ 'localhost' ถ้าไม่ติด
$DB_NAME = 'ProGearHub';  // ต้องตรงกับชื่อ DB ที่คุณสร้าง
$DB_USER = 'root';        // XAMPP ส่วนใหญ่ user=root
$DB_PASS = '';            // XAMPP ปกติรหัสว่าง ถ้ามีรหัสให้ใส่

// ---------- ต่อ PDO ----------
$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";
// ถ้า MySQL ใช้พอร์ตที่ไม่ใช่ 3306 ให้เติม ;port=xxxx ต่อท้าย DSN
// $dsn = "mysql:host=$DB_HOST;port=3307;dbname=$DB_NAME;charset=utf8mb4";

try {
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);

  echo "<p>✅ Connected to DB successfully.</p>";

  // เช็คเวอร์ชันเซิร์ฟเวอร์ (ช่วยวิเคราะห์ฟีเจอร์ SQL)
  $ver = $pdo->query("SELECT VERSION() AS v")->fetch()['v'] ?? 'unknown';
  echo "<p>Server version: <b>{$ver}</b></p>";

  // สร้างตารางทดสอบเล็กๆ (จะ drop ทิ้งทีหลัง)
  $pdo->exec("CREATE TABLE IF NOT EXISTS _conn_test (
      id INT AUTO_INCREMENT PRIMARY KEY,
      note VARCHAR(50) NOT NULL
    ) ENGINE=InnoDB");

  // เขียน–อ่าน
  $pdo->prepare("INSERT INTO _conn_test (note) VALUES (?)")->execute(['hello']);
  $val = $pdo->query("SELECT note FROM _conn_test ORDER BY id DESC LIMIT 1")->fetchColumn();
  echo "<p>Round-trip test value: <b>{$val}</b></p>";

  // เคลียร์
  $pdo->exec("DROP TABLE IF EXISTS _conn_test");

  echo "<p>🎉 Everything looks good.</p>";

} catch (Throwable $e) {
  echo "<p>❌ DB ERROR:</p><pre>".htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')."</pre>";
  // debug เพิ่มเติม
  echo "<hr><p>Debug DSN: <code>".htmlspecialchars($dsn, ENT_QUOTES, 'UTF-8')."</code></p>";
  echo "<p>Check: host=$DB_HOST, db=$DB_NAME, user=$DB_USER</p>";
}

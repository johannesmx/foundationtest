<?php
// includes/config.php

// ⚠️ ตั้งชื่อตาม DB ที่คุณสร้างจริง (แนะนำใช้ Progear_Hub_Panita ไม่มีช่องว่าง)
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'Progear_Hub_Panita'); // ถ้าคุณสร้างชื่ออื่น ให้แก้ตรงนี้
define('DB_USER', 'root');
define('DB_PASS', ''); // XAMPP ส่วนใหญ่ค่าว่าง

// โฟลเดอร์โปรเจกต์มีช่องว่าง ต้องเข้ารหัสเป็น %20 ใน URL
define('BASE_URL', 'http://localhost/Progear%20Hub%20Panita/');

// เปิด/ปิดโหมดดีบัก (TRUE = โชว์ error ชัดๆ ช่วยแก้ปัญหา)
define('APP_DEBUG', true);

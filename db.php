<?php
$host = "localhost";
$user = "root";       // เปลี่ยนตาม user ของคุณ
$pass = "";           // เปลี่ยนตาม password ของคุณ
$dbname = "news_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* กำหนดให้ส่งข้อมูลเป็น utf8mb4 แบบสากล 
  ตัวนี้จะเปิดทางให้ภาษาลาว, ไทย, อังกฤษ และอิโมจิ แสดงผลได้ถูกต้อง ไม่เป็นตัวหนอนหรือเครื่องหมายคำถาม (?)
*/
$conn->set_charset("utf8mb4");

// เพิ่มคำสั่งนี้เพื่อบังคับให้คิวรีข้อมูลด้วย Collation แบบ Unicode สากล
$conn->query("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
?>
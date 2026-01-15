<?php
$host = "localhost";
$dbname = "it67040233126";   
$user = "it67040233126";
$pass = "X9M1F2F7";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        // เพิ่มตัวเลือกเพื่อป้องกัน SQL Injection และบังคับใช้ UTF-8
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว"); // ปิด $e->getMessage() เมื่อใช้งานจริงเพื่อความปลอดภัย
}
?>
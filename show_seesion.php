<?php
session_start(); // เริ่มต้นใช้งาน session

if (isset($_SESSION['username']) && isset($_SESSION['role'])) {
    echo "ชื่อผู้ใช้: " . $_SESSION['username'] . "<br>";
    echo "สิทธิ์: " . $_SESSION['role'];
} else {
    echo "ยังไม่มีข้อมูล session";
}
?>

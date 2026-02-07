<?php
/*
 * Database Connection File (MySQLi Version)
 * Location: C:\xampp\htdocs\BookShop Management\db.php
 */

$host = "localhost";
$db_name = "library_db";
$username = "root";
$password = ""; 

// إنشاء الاتصال باستخدام mysqli
$conn = mysqli_connect($host, $username, $password, $db_name);

// التحقق من الاتصال
if (!$conn) {
    die("Connection Error: " . mysqli_connect_error());
}

// ضبط الترميز ليدعم اللغة العربية بشكل صحيح
mysqli_set_charset($conn, "utf8");
?>
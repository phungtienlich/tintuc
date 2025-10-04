<?php
$host = "localhost";
$user = "root";     // mặc định XAMPP user là root
$pass = "";         // mặc định XAMPP không có mật khẩu
$db   = "tintuc";   // tên database của bạn

// Kết nối MySQLi
$conn = new mysqli($host, $user, $pass, $db);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Đặt charset để hỗ trợ tiếng Việt
$conn->set_charset("utf8mb4");
?>

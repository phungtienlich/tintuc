<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];

    // Mã hóa mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Kiểm tra username đã tồn tại chưa
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Tên tài khoản đã tồn tại!";
    } else {
        // Thêm user mới, mặc định role là 'user'
        $stmt = $conn->prepare("INSERT INTO users (username, password, email, phone, role) 
                                VALUES (?, ?, ?, ?, 'user')");
        $stmt->bind_param("ssss", $username, $hashed_password, $email, $phone);

        if ($stmt->execute()) {
            echo "Đăng ký thành công! <a href='dangnhap.php'>Đăng nhập ngay</a>";
        } else {
            echo "Lỗi: " . $stmt->error;
        }
    }
}
?>

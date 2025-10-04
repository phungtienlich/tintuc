<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .register-box {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 350px;
        }
        .register-box h2 {
            text-align: center;
            color: #FFA54F;
            margin-bottom: 20px;
        }
        .register-box input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        .register-box button {
            width: 100%;
            padding: 10px;
            background: #FFA54F;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
        }
        .register-box button:hover {
            background: #ff8800;
        }
        .register-box .login-link {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }
        .register-box .login-link a {
            color: #FFA54F;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>Đăng ký</h2>
        <form action="xuly_dangky.php" method="post">
            <input type="text" name="username" placeholder="Tài khoản" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <input type="email" name="email" placeholder="Gmail" required>
            <input type="tel" name="phone" placeholder="Số điện thoại" required>
            <button type="submit">Đăng ký</button>
        </form>
        <div class="login-link">
            Đã có tài khoản? <a href="dangnhap.php">Đăng nhập</a>
        </div>
    </div>
</body>
</html>

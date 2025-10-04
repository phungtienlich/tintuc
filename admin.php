<?php
session_start();
include 'config.php';

// Chỉ admin mới vào được
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Bạn không có quyền truy cập trang này!");
}

// Xử lý thêm bài viết
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = $_SESSION['username'];

    // Xử lý upload ảnh
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target = "uploads/" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image = $target;
    } else {
        $image = null; // không bắt buộc ảnh
    }

    // Lưu vào database
    $sql = "INSERT INTO articles (title, content, author, image, created_at)
            VALUES ('$title', '$content', '$author', " . 
            ($image ? "'$image'" : "NULL") . ", NOW())";

    if ($conn->query($sql)) {
        echo "<p style='color:green'>Thêm bài viết thành công!</p>";
    } else {
        echo "<p style='color:red'>Lỗi: " . $conn->error . "</p>";
    }
}

// Lấy danh sách bài viết
$list = $conn->query("SELECT * FROM articles ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản trị Admin</title>
</head>
<body>
    <h1>Trang quản trị</h1>
<a href="tintuc.php">
    <button type="button">Quay về trang chủ</button>
</a>
<br><br>

    <h2>Thêm bài viết</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Tiêu đề" required><br><br>
        <textarea name="content" placeholder="Nội dung" rows="5" required></textarea><br><br>
        <input type="file" name="image" accept="image/*"><br><br>
        <button type="submit" name="submit">Đăng bài</button>
    </form>

    <h2>Danh sách bài viết</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Tiêu đề</th>
            <th>Tác giả</th>
            <th>Ngày đăng</th>
            <th>Hành động</th>
        </tr>
        <?php while($row = $list->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['author']) ?></td>
                <td><?= $row['created_at'] ?></td>
                <td>
                    <a href="edit_article.php?id=<?= $row['id'] ?>">Sửa</a> | 
                    <a href="delete_article.php?id=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa bài viết này không?')">Xóa</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

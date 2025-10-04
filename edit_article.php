<?php
include 'config.php';
session_start();

// Chỉ admin mới được sửa
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Bạn không có quyền!");
}

// Lấy ID từ URL
if (!isset($_GET['id'])) {
    die("Không tìm thấy bài viết!");
}
$id = intval($_GET['id']);

// Lấy thông tin bài viết hiện tại
$sql = "SELECT * FROM articles WHERE id = $id";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    die("Bài viết không tồn tại!");
}
$article = $result->fetch_assoc();

// Nếu submit form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title   = $_POST['title'];
    $content = $_POST['content'];

    // Xử lý ảnh (nếu có upload ảnh mới)
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target = "uploads/" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image = $target;

        // Cập nhật cả ảnh
        $sql = "UPDATE articles 
                SET title='$title', content='$content', image='$image'
                WHERE id=$id";
    } else {
        // Không đổi ảnh
        $sql = "UPDATE articles 
                SET title='$title', content='$content'
                WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green'>Cập nhật thành công!</p>";
        echo "<a href='admin.php'>Quay về quản trị</a>";
        exit();
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa bài viết</title>
</head>
<body>
    <h1>Sửa bài viết</h1>
    <form method="post" enctype="multipart/form-data">
        <label>Tiêu đề:</label><br>
        <input type="text" name="title" value="<?= htmlspecialchars($article['title']) ?>" required><br><br>

        <label>Nội dung:</label><br>
        <textarea name="content" rows="5" required><?= htmlspecialchars($article['content']) ?></textarea><br><br>

        <label>Ảnh hiện tại:</label><br>
        <?php if ($article['image']): ?>
            <img src="<?= $article['image'] ?>" width="150"><br>
        <?php else: ?>
            <p>Không có ảnh</p>
        <?php endif; ?>
        <br>
        <label>Đổi ảnh mới (không bắt buộc):</label>
        <input type="file" name="image" accept="image/*"><br><br>

        <button type="submit">Lưu thay đổi</button>
    </form>
</body>
</html>

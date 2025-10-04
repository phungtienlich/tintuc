<?php
include 'config.php';

if (!isset($_GET['id'])) {
    die("Không có ID bài viết!");
}

$id = (int)$_GET['id'];
$sql = "SELECT * FROM articles WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die("Bài viết không tồn tại!");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($row['title']); ?></title>
</head>
<body>
    <h1><?php echo htmlspecialchars($row['title']); ?></h1>
    <p><i>Tác giả: <?php echo htmlspecialchars($row['author']); ?> - Ngày đăng: <?php echo htmlspecialchars($row['created_at']); ?></i></p>
    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="" style="max-width:400px;">
    <div><?php echo nl2br(htmlspecialchars($row['content'])); ?></div>
    <p><a href="tintuc.php">⬅ Quay lại trang chủ</a></p>
</body>
</html>

<?php
include "config.php";

// Hàm tóm tắt nội dung
function excerpt($html, $len = 200) {
    $text = strip_tags($html);
    return mb_substr($text, 0, $len, "UTF-8") . (mb_strlen($text, "UTF-8") > $len ? "..." : "");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo Mới</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; }
        /* Header */
        .header { display: flex; align-items: center; justify-content: space-between; padding: 8px 20px; background: #fff; border-bottom: 1px solid #ddd; }
        .logo { font-size: 24px; font-weight: bold; color:#FFA54F; }
        .search-box { flex: 1; margin: 0 20px; position: relative; max-width: 500px; }
        .search-box input { width: 100%; padding: 8px 35px 8px 10px; border: 1px solid #ccc; border-radius: 20px; }
        .search-box button { position: absolute; right: 5px; top: 5px; bottom: 5px; background: none; border: none; cursor: pointer; }
        .icons { display: flex; gap: 15px; font-size: 20px; cursor: pointer; position: relative; }
        /* Dropdown menu */
        .dropdown { display: none; position: absolute; top: 35px; right: 50px; background: #fff; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,.1); padding: 10px; z-index: 100; }
        .dropdown button { display: block; width: 120px; padding: 8px; margin: 5px 0; border: none; border-radius: 5px; cursor: pointer; background: #f0f0f0; }
        .dropdown button:hover { background: #ddd; }
        /* Thanh menu */
        .nav { display: flex; gap: 20px; background: #7EC0EE; padding: 10px 20px; }
        .nav a { color: #fff; text-decoration: none; font-weight: bold; }
        .nav a:hover { text-decoration: underline; }
        /* MAIN CONTENT */
        .main { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; padding: 20px; max-width: 1200px; margin: auto; }
        .featured img { width: 100%; height: auto; border-radius: 10px; margin-bottom: 10px; }
        .featured h2 { margin: 10px 0; font-size: 24px; }
        .featured h2 a { text-decoration: none; color: #222; }
        .featured h2 a:hover { color: #0077aa; }
        .featured .meta { font-size: 14px; color: #666; margin-bottom: 8px; }
        .news-list { display: flex; flex-direction: column; gap: 15px; }
        .news-item { display: flex; gap: 10px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .news-item img { width: 90px; height: 60px; object-fit: cover; border-radius: 6px; }
        .news-item h3 { font-size: 16px; margin: 0; }
        .news-item h3 a { color: #222; text-decoration: none; }
        .news-item h3 a:hover { color: #0077aa; }
        .news-item .meta { font-size: 13px; color: #888; }
        .empty { padding: 20px; color: #777; }
        @media (max-width: 768px) { .main { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo">PhungTienLich</div>
        <div class="search-box">
            <input type="text" placeholder="Nhập nội dung tìm kiếm">
            <button>🔍</button>
        </div>
        <div class="icons">
            <span id="user-icon">👤</span>
            <div class="dropdown" id="user-menu">
                <button onclick="window.location.href='dangnhap.php'">Đăng nhập</button>
                <button onclick="window.location.href='dangky.php'">Đăng ký</button>
            </div>
            <span>🔔</span>
            <span>☰</span>
        </div>
    </div>

    <!-- Menu -->
    <div class="nav">
        <a href="#">NÓNG</a>
        <a href="#">MỚI</a>
        <a href="#">VIDEO</a>
        <a href="#">CHỦ ĐỀ</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">
        <!-- Tin nổi bật -->
        <div class="featured">
            <?php
            $featured = $conn->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 1");
            if ($featured && $featured->num_rows > 0) {
                $f = $featured->fetch_assoc();
                echo $f['image'] ? "<img src='".htmlspecialchars($f['image'])."' alt=''>" : "";
                echo "<h2><a href='view.php?id={$f['id']}'>".htmlspecialchars($f['title'])."</a></h2>";
                echo "<div class='meta'>".htmlspecialchars($f['author'])." • ".htmlspecialchars($f['created_at'])."</div>";
                echo "<p>".htmlspecialchars(excerpt($f['content'], 220))."</p>";
            } else {
                echo "<div class='empty'>Chưa có bài viết nào.</div>";
            }
            ?>
        </div>

        <!-- Danh sách tin -->
        <div class="news-list">
            <?php
            $list = $conn->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 6 OFFSET 1");
            if ($list && $list->num_rows > 0) {
                while ($row = $list->fetch_assoc()) {
                    echo "<div class='news-item'>";
                    echo $row['image'] ? "<img src='".htmlspecialchars($row['image'])."' alt=''>" : "<img src='' alt='' style='visibility:hidden'>";
                    echo "<div>";
                    echo "<h3><a href='view.php?id={$row['id']}'>".htmlspecialchars($row['title'])."</a></h3>";
                    echo "<div class='meta'>".htmlspecialchars($row['author'])." • ".htmlspecialchars($row['created_at'])."</div>";
                    echo "</div></div>";
                }
            } else {
                echo "<div class='empty'>Không có thêm bài viết.</div>";
            }
            ?>
        </div>
    </div>

    <script>
        const userIcon = document.getElementById("user-icon");
        const userMenu = document.getElementById("user-menu");
        userIcon.addEventListener("click", () => {
            userMenu.style.display = (userMenu.style.display === "block") ? "none" : "block";
        });
        document.addEventListener("click", (e) => {
            if (!userIcon.contains(e.target) && !userMenu.contains(e.target)) {
                userMenu.style.display = "none";
            }
        });
    </script>
</body>
</html>

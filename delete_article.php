<?php
include 'config.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Bạn không có quyền!");
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM articles WHERE id = $id";
    if ($conn->query($sql)) {
        header("Location: admin.php");
        exit;
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

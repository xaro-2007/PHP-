<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $productName = $_POST['productName'];
    $productPrice = $_POST['productPrice'];

    // Thêm sản phẩm vào session
    if (!isset($_SESSION['products'])) {
        $_SESSION['products'] = [];
    }

    array_push(array: $_SESSION['products'], values: ['name' => $productName, 'price' => $productPrice]);  

// Chuyển hướng về trang chủ
header("Location: index.php");
exit();
}
?>
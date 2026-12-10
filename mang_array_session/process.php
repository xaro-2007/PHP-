
<?php
session_start();

// Khởi tạo mảng sản phẩm
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

// Kiểm tra phương thức gửi dữ liệu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Lấy hành động người dùng muốn thực hiện
    $action = $_POST['action'];

    // CHỨC NĂNG THÊM SẢN PHẨM
    if ($action === 'add') {

        $productName = trim($_POST['productName']);
        $productPrice = $_POST['productPrice'];

        if ($productName === '' || !is_numeric($productPrice) || $productPrice < 0) {
            die("Dữ liệu không hợp lệ!");
        }

        $newProduct = [
            'name' => $productName,
            'price' => $productPrice
        ];

        array_push($_SESSION['products'], $newProduct);

    }

    // CHỨC NĂNG SỬA SẢN PHẨM
    elseif ($action === 'edit') {

        $id = $_POST['id'];

        $productName = trim($_POST['productName']);
        $productPrice = $_POST['productPrice'];

        if (
            !isset($_SESSION['products'][$id]) ||
            $productName === '' ||
            !is_numeric($productPrice) ||
            $productPrice < 0
        ) {
            die("Dữ liệu không hợp lệ!");
        }

        // Cập nhật sản phẩm theo ID
        $_SESSION['products'][$id] = [
            'name' => $productName,
            'price' => $productPrice
        ];

    }

    // CHỨC NĂNG XÓA SẢN PHẨM
    elseif ($action === 'delete') {

        $id = $_POST['id'];

        if (isset($_SESSION['products'][$id])) {

            // Xóa sản phẩm khỏi Session
            unset($_SESSION['products'][$id]);

        }

    }

    // Quay về trang chủ
    header("Location: index.php");
    exit();
}
?>

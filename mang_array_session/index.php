
<?php
session_start();

// Kiểm tra danh sách sản phẩm
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

// Lấy danh sách sản phẩm
$products = $_SESSION['products'];

// Kiểm tra người dùng có chọn sửa sản phẩm không
$editProduct = null;
$editId = null;

if (isset($_GET['edit'])) {
    $editId = $_GET['edit'];

    if (isset($products[$editId])) {
        $editProduct = $products[$editId];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
</head>
<body>

    <h1>Quản lý sản phẩm</h1>

    <!-- FORM THÊM SẢN PHẨM -->
    <h2>Thêm sản phẩm mới</h2>

    <form action="process.php" method="post">

        <input type="hidden" name="action" value="add">

        <label>Tên sản phẩm:</label>
        <input type="text" name="productName" required>

        <br><br>

        <label>Giá:</label>
        <input type="number" name="productPrice" step="0.01" min="0" required>

        <br><br>

        <button type="submit">Thêm sản phẩm</button>

    </form>

    <hr>

    <!-- DANH SÁCH SẢN PHẨM -->
    <h2>Danh sách sản phẩm</h2>

    <ul>

        <?php if (!empty($products)): ?>

            <?php foreach ($products as $id => $product): ?>

                <li>
                    <?php
                    echo htmlspecialchars($product['name']);
                    ?>

                    -

                    <?php
                    echo htmlspecialchars((string)$product['price']);
                    ?> VNĐ

                    <!-- NÚT SỬA -->
                    <a href="index.php?edit=<?php echo $id; ?>">
                        Sửa
                    </a>

                    <!-- NÚT XÓA -->
                    <form action="process.php" method="post"
                          style="display:inline;">

                        <input type="hidden" name="action" value="delete">

                        <input type="hidden" name="id"
                               value="<?php echo $id; ?>">

                        <button type="submit"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                            Xóa
                        </button>

                    </form>

                </li>

            <?php endforeach; ?>

        <?php else: ?>

            <li>Chưa có sản phẩm nào.</li>

        <?php endif; ?>

    </ul>

    <hr>

    <!-- FORM SỬA SẢN PHẨM -->
    <?php if ($editProduct !== null): ?>

        <h2>Sửa sản phẩm</h2>

        <form action="process.php" method="post">

            <input type="hidden" name="action" value="edit">

            <input type="hidden" name="id"
                   value="<?php echo $editId; ?>">

            <label>Tên sản phẩm:</label>

            <input type="text" name="productName"
                   value="<?php echo htmlspecialchars($editProduct['name']); ?>"
                   required>

            <br><br>

            <label>Giá:</label>

            <input type="number" name="productPrice"
                   value="<?php echo htmlspecialchars((string)$editProduct['price']); ?>"
                   step="0.01" min="0" required>

            <br><br>

            <button type="submit">Cập nhật sản phẩm</button>

            <a href="index.php">Hủy</a>

        </form>

    <?php endif; ?>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm sản phẩm mới</h1>

    <form action="process.php" method="post">
        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName" name="productName" required>
        <br><br>
        <label for="productPrice">Giá:</label>
        <input type="number" id="productPrice" name="productPrice" step="0.01" required>
        <br><br>
        <button type="submit">Thêm sản phẩm</button>
    </form>

    <div id="productList">
        <h2>Danh sách sản phẩm</h2>
        <ul>
            <?php
            // Hiển thị danh sách sản phẩm từ session
            session_start();
            if (isset($_SESSION['products'])) {
                foreach ($_SESSION['products'] as $product) {
                    echo "<li>{$product['name']} - {$product['price']} VNĐ</li>";
                }
            } else {
                echo "<li>Chưa có sản phẩm nào.</li>";
            }
            ?>
        </ul>

    </div>
</body>
</html>
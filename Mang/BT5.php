<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form action="">
        <label for="id">Mã sản phẩm:</label>
        <input type="text" id="id" name="id"><br><br>

        <label for="name">Tên sản phẩm:</label>
        <input type="text" id="name" name="name"><br><br>

        <label for="price">Giá:</label>
        <input type="number" id="price" name="price"><br><br>

        <label for="image">Ảnh sản phẩm:</label>
        <input type="text" id="image" name="image"><br><br>

        <input type="submit" value="Thêm sản phẩm">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $id = $_GET['id'] ?? '';
        $name = $_GET['name'] ?? '';
        $price = $_GET['price'] ?? '';
        $image = $_GET['image'] ?? '';

        if ($id && $name && $price && $image) {
            echo "<h2>Thông tin sản phẩm:</h2>";
            echo "<p>Mã sản phẩm: $id</p>";
            echo "<p>Tên sản phẩm: $name</p>";
            echo "<p>Giá: $price</p>";
            echo "<p>Ảnh sản phẩm: <img src='$image' alt='Ảnh sản phẩm' width='100'></p>";
        } else {
            echo "<p>Vui lòng điền đầy đủ thông tin sản phẩm.</p>";
        }
    }
    ?>

</body>
</html>
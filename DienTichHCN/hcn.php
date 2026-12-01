<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="hcn.php" method="post">
        <h1>Diện tích hình chữ nhật</h1>
        <label for="length">Chiều dài:</label>
        <input type="number" name="length" id="length" required><br><br>

        <label for="width">Chiều rộng:</label>
        <input type="number" name="width" id="width" required><br><br>

        <input type="submit" value="Tính diện tích">
    </form>


<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"
        && isset($_POST["length"])
        && isset($_POST["width"])) {

        $length = $_POST["length"];
        $width = $_POST["width"];
        $area = $length * $width;

        echo "<p>Diện tích hình chữ nhật: " . $area . "</p>";

        switch (true) {
            case ($area > 90):
                echo "<p>Kết quả: Xuất sắc</p>";
                break;

            case ($area > 80):
                echo "<p>Kết quả: Giỏi</p>";
                break;

            case ($area > 70):
                echo "<p>Kết quả: Khá</p>";
                break;

            case ($area > 60):
                echo "<p>Kết quả: Trung bình</p>";
                break;

            default:
                echo "<p>Kết quả: Yếu</p>";
                break;
        }
    }
?>

</body>
</html>
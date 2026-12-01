<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Ví dụ về Mảng trong PHP</title>
    <style>

    </style>
</head>
<body>

    <?php
    $colors = array("Red", "Green", "Blue");

    foreach ($colors as $color) {
        echo "<span style='color: $color;'>$color</span><br>";
    }
    ?>

</body>
</html>
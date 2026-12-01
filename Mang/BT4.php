
<?php
// Khai báo mảng kết hợp chứa 8 sản phẩm
$products = array(
    "sp1" => array(
        "image" => "https://i.pinimg.com/736x/79/56/07/7956072ac47c9232299efa9da1c678f4.jpg",
        "name" => "Áo dài đỏ",
        "price" => 150000
    ),

    "sp2" => array(
        "image" => "https://i.pinimg.com/1200x/59/1b/09/591b09f77dd2c538a86e946c5f952f31.jpg",
        "name" => "Áo dài trắng hồng",
        "price" => 220000
    ),

    "sp3" => array(
        "image" => "https://i.pinimg.com/736x/37/48/ce/3748cedcce006cd2d2d21b6b1edf5ec3.jpg",
        "name" => "Áo dài xanh nhạt",
        "price" => 320000
    ),

    "sp4" => array(
        "image" => "https://i.pinimg.com/1200x/3a/ba/5f/3aba5f1d51958282e941153c106ed37e.jpg",
        "name" => "Áo dài xám hồng",
        "price" => 180000
    ),

    "sp5" => array(
        "image" => "https://i.pinimg.com/736x/17/e2/45/17e245ecce0f3e673f1ce542cc46b587.jpg",
        "name" => "Áo dài Xanh dương",
        "price" => 280000
    ),

    "sp6" => array(
        "image" => "https://i.pinimg.com/1200x/8a/26/8a/8a268af372afbf4f2412fcaeb51a9e8d.jpg",
        "name" => "Áo dài nhiều màu",
        "price" => 50000
    ),

    "sp7" => array(
        "image" => "https://i.pinimg.com/736x/28/45/0c/28450cf7909fdc04f344402b7012254d.jpg",
        "name" => "Áo dài sang trọng",
        "price" => 120000
    ),

    "sp8" => array(
        "image" => "https://i.pinimg.com/736x/98/ca/f1/98caf1973f157367108e050a47705d68.jpg",
        "name" => "Áo dài hồng đào",
        "price" => 190000
    )
);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>

    <style>
        .container {
            width: 1000px;
            margin: 30px auto;
        }

        .product-list {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .product {
            border: 1px solid #ccc;
            padding: 15px;
            text-align: center;
        }

        .product img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        
    </style>
</head>

<body>

<div class="container">

    <h2>DANH SÁCH SẢN PHẨM</h2>

    <div class="product-list">

        <?php
        foreach ($products as $key => $value) {
        ?>

            <div class="product">

                <img src="<?php echo $value["image"]; ?>"
                     alt="<?php echo $value["name"]; ?>">

                <h3>
                    <?php echo $value["name"]; ?>
                </h3>

                <p class="price">
                    <?php echo number_format($value["price"]); ?> VNĐ
                </p>

            </div>

        <?php
        }
        ?>

    </div>

</div>

</body>
</html>

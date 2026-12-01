
<?php
// 1. KHAI BÁO MẢNG SẢN PHẨM
$products = [
    [
        "ma" => "SP01",
        "ten" => "Sữa rửa mặt",
        "hinhanh" => "https://i.pinimg.com/736x/c1/27/36/c1273604ccdd5d0e489a3a934c3ba24b.jpg",
        "gia" => 150000,
        "soluong" => 20,
        "mota" => "Làm sạch da dịu nhẹ"
    ],
    [
        "ma" => "SP02",
        "ten" => "Toner cấp ẩm",
        "hinhanh" => "https://i.pinimg.com/736x/99/6a/f1/996af12c4fecf1970801a0146e78ac41.jpg",
        "gia" => 220000,
        "soluong" => 15,
        "mota" => "Cấp ẩm cho da"
    ],
    [
        "ma" => "SP03",
        "ten" => "Serum dưỡng da",
        "hinhanh" => "https://i.pinimg.com/1200x/0a/de/92/0ade92d4314fa22f320ad73c215c9e47.jpg",
        "gia" => 320000,
        "soluong" => 10,
        "mota" => "Dưỡng da chuyên sâu"
    ]
];

// 2. THÊM SẢN PHẨM
if (isset($_POST["them"])) {

    $ma = $_POST["ma"];
    $ten = $_POST["ten"];
    $hinhanh = $_POST["hinhanh"];
    $gia = $_POST["gia"];
    $soluong = $_POST["soluong"];
    $mota = $_POST["mota"];

    // Kiểm tra mã sản phẩm đã tồn tại chưa
    $tonTai = false;

    foreach ($products as $product) {
        if ($product["ma"] == $ma) {
            $tonTai = true;
            break;
        }
    }

    if (!$tonTai) {
        $products[] = [
            "ma" => $ma,
            "ten" => $ten,
            "hinhanh" => $hinhanh,
            "gia" => $gia,
            "soluong" => $soluong,
            "mota" => $mota
        ];
    } else {
        echo "Mã sản phẩm đã tồn tại!";
    }
}

// 3. SỬA SẢN PHẨM
if (isset($_POST["sua"])) {

    $ma = $_POST["ma"];

    foreach ($products as $key => $product) {

        if ($product["ma"] == $ma) {

            $products[$key]["ten"] = $_POST["ten"];
            $products[$key]["hinhanh"] = $_POST["hinhanh"];
            $products[$key]["gia"] = $_POST["gia"];
            $products[$key]["soluong"] = $_POST["soluong"];
            $products[$key]["mota"] = $_POST["mota"];

            break;
        }
    }
}

// 4. XÓA SẢN PHẨM
if (isset($_POST["xoa"])) {

    $ma = $_POST["ma"];

    foreach ($products as $key => $product) {

        if ($product["ma"] == $ma) {

            unset($products[$key]);
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <style>
        body {
            font-family: Arial;
            margin: 30px;
        }

        input {
            padding: 8px;
            margin: 5px;
        }

        button {
            padding: 8px 15px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #eee;
        }

        img {
            width: 70px;
            height: 70px;
            object-fit: cover;
        }
    </style>
</head>

<body>

<h2>QUẢN LÝ SẢN PHẨM</h2>

<!-- FORM NHẬP THÔNG TIN -->
<form method="POST">

    <input type="text" name="ma" placeholder="Mã sản phẩm" required>

    <input type="text" name="ten" placeholder="Tên sản phẩm" required>

    <input type="text" name="hinhanh" placeholder="Đường dẫn hình ảnh">

    <input type="number" name="gia" placeholder="Giá sản phẩm" required>

    <input type="number" name="soluong" placeholder="Số lượng" required>

    <input type="text" name="mota" placeholder="Mô tả">

    <br><br>

    <button type="submit" name="them">Thêm sản phẩm</button>

    <button type="submit" name="sua">Sửa sản phẩm</button>

    <button type="submit" name="xoa"
        onclick="return confirm('Bạn có chắc muốn xóa?')">
        Xóa sản phẩm
    </button>

</form>

<!-- HIỂN THỊ DANH SÁCH -->
<h2>DANH SÁCH SẢN PHẨM</h2>

<table>

    <tr>
        <th>Mã</th>
        <th>Tên</th>
        <th>Hình ảnh</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Mô tả</th>
    </tr>

    <?php foreach ($products as $product) { ?>

    <tr>

        <td><?php echo $product["ma"]; ?></td>

        <td><?php echo $product["ten"]; ?></td>

        <td>
            <img src="<?php echo htmlspecialchars($product["hinhanh"]); ?>">
        </td>

        <td>
            <?php echo number_format($product["gia"]); ?> VNĐ
        </td>

        <td><?php echo $product["soluong"]; ?></td>

        <td><?php echo htmlspecialchars($product["mota"]); ?></td>

    </tr>

    <?php } ?>

</table>

</body>
</html>

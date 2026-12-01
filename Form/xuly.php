<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính điểm học sinh</title>
</head>
<body>

    <h2>FORM TÍNH ĐIỂM HỌC SINH</h2>

    <form method="POST" action="">

        <label>Điểm học kỳ 1:</label>
        <input type="number"
               name="diemHK1"
               min="0"
               max="10"
               step="0.1"
               required>
        <br><br>

        <label>Điểm học kỳ 2:</label>
        <input type="number"
               name="diemHK2"
               min="0"
               max="10"
               step="0.1"
               required>
        <br><br>

        <label>Chọn học kỳ:</label>
        <select name="hocky" required>
            <option value="">-- Chọn học kỳ --</option>
            <option value="1">Học kỳ 1</option>
            <option value="2">Học kỳ 2</option>
        </select>
        <br><br>

        <button type="submit" name="tinhdiem">
            Tính điểm
        </button>

    </form>

    <?php

    if (isset($_POST['tinhdiem'])) {

        $diemHK1 = $_POST['diemHK1'];
        $diemHK2 = $_POST['diemHK2'];
        $hocky = $_POST['hocky'];

        $loi = [];

        // Kiểm tra điểm học kỳ 1
        if (!is_numeric($diemHK1) || $diemHK1 < 0 || $diemHK1 > 10) {
            $loi[] = "Điểm học kỳ 1 phải từ 0 đến 10!";
        }

        // Kiểm tra điểm học kỳ 2
        if (!is_numeric($diemHK2) || $diemHK2 < 0 || $diemHK2 > 10) {
            $loi[] = "Điểm học kỳ 2 phải từ 0 đến 10!";
        }

        // Kiểm tra học kỳ
        if ($hocky != "1" && $hocky != "2") {
            $loi[] = "Vui lòng chọn học kỳ hợp lệ!";
        }

        // Nếu có lỗi
        if (!empty($loi)) {

            echo "<h3 style='color:red'>DỮ LIỆU KHÔNG HỢP LỆ</h3>";

            foreach ($loi as $thongbao) {
                echo $thongbao . "<br>";
            }

        } else {

            $ketqua = 0;
            $tenHK = "";

            // Tính điểm bằng Switch Case
            switch ($hocky) {

                case "1":
                    $ketqua = ($diemHK1 + $diemHK2) / 2;
                    $tenHK = "Học kỳ 1";
                    break;

                case "2":
                    $ketqua = ($diemHK1 + $diemHK2 * 2) / 3;
                    $tenHK = "Học kỳ 2";
                    break;
            }

            // Xuất kết quả
            echo "<h2>KẾT QUẢ</h2>";
            echo "Điểm học kỳ 1: " . $diemHK1 . "<br>";
            echo "Điểm học kỳ 2: " . $diemHK2 . "<br>";
            echo "Học kỳ được chọn: " . $tenHK . "<br>";
            echo "Điểm trung bình: " . round($ketqua, 2);

        }
    }

    ?>

</body>
</html>




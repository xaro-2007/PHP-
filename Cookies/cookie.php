
<?php
// Kiểm tra người dùng có nhấn Submit không
if (isset($_POST['submit'])) {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    // Lưu thông tin vào Cookies trong 1 giờ
    setcookie("fullname", $fullname, time() + 3600, "/");
    setcookie("email", $email, time() + 3600, "/");
    setcookie("address", $address, time() + 3600, "/");

    // Chuyển hướng về trang hiện tại
    header("Location: cookie.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Information Login</title>

    <style>
        body {
            background-color: #c5ffff;
            font-family: Arial;
            padding: 20px;
        }

        h1 {
            background-color: purple;
            color: white;
            text-align: center;
        }

        form {
            background-color: #ffcc66;
            padding: 10px;

        }

        .form-group {
            display: flex;
            margin-bottom: 5px;
        }

        label {
            width: 35%;
            font-size: 25px;
            font-weight: bold;
            color: blue;
        }

        input {
            width: 60%;
            font-size: 22px;
            background-color: #c5e8e0;
        }

        button {
            display: block;
            margin: auto;
            font-size: 20px;
            padding: 5px 15px;
        }

        .result {
            background-color: #00bce8;
            border: 3px solid #0099cc;
            color: white;
            text-align: center;
            font-size: 25px;
            padding: 10px;
            margin-top: 30px;
        }

        a {
            color: blue;
        }
    </style>
</head>

<body>

    <h1>INFORMATION LOGIN</h1>

    <form method="POST" action="">

        <div class="form-group">
            <label>Fullname:</label>
            <input type="text" name="fullname" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Address:</label>
            <input type="text" name="address" required>
        </div>

        <button type="submit" name="submit">
            Submit
        </button>

    </form>

    <?php if (isset($_COOKIE['fullname'])): ?>

        <div class="result">
            Thông tin khách hàng:<br>

            <?php
                echo htmlspecialchars($_COOKIE['fullname']);
                echo " - ";
                echo htmlspecialchars($_COOKIE['email']);
                echo " - ";
                echo htmlspecialchars($_COOKIE['address']);
            ?>

            <br>
            <a href="thongtin.php">Click here!</a>

        </div>

    <?php endif; ?>

</body>
</html>
        
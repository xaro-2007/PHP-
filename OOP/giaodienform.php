<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="xuly.php" method="POST">
        <label for="name">Tên sinh viên:</label>
        <input type="text" id="name" name="name"><br><br>

        <label for="age">Tuổi sinh viên:</label>
        <input type="number" id="age" name="age"><br><br>

        <button type="submit">Gửi thông tin</button>
    </form>

        <p> Thông tin sinh viên</p>
        <?php echo "Tên sinh viên: " . $_POST['name'] . "<br>";
        echo "Tuổi sinh viên: " . $_POST['age'] . "<br>";
        ?>

</body>
</html>
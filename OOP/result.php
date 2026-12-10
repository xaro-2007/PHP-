<?php
require_once 'Student.php';

$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? 0;

$student = new Student($name, $age);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Kết quả sinh viên - OOP Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <?php $student->showInfo(); ?>
        <a href="index.php" class="btn btn-secondary mt-3">Quay lại</a>
    </div>
</body>

</html>

<?php

session_start();

$_SESSION["students"] = [

    [
        "name" => "Xa Rơ",
        "age" => 19,
        "class" => "PNV28B"
    ],

    [
        "name" => "Ngọc Linh",
        "age" => 21,
        "class" => "PNV28A"
    ],

    [
        "name" => "Minh Nhật",
        "age" => 19,
        "class" => "PNV28B"
    ],

    [
        "name" => "Thị Nhên",
        "age" => 19,
        "class" => "PNV28A"
    ]

];

foreach ($_SESSION["students"] as $index => $student) {

    echo "Sinh viên " . ($index + 1) . ": <br>";

    echo "Tên: " . $student["name"] . "<br>";

    echo "Tuổi: " . $student["age"] . "<br>";

    echo "Lớp: " . $student["class"] . "<br>";

    echo "<br>";

}

?>

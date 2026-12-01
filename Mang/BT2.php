<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $persons = array("Marry"=>"Female", "John"=>"Male", "Alice"=>"Female");
    foreach ($persons as $name => $gender) {
        echo "$name is a $gender.<br>";
    }

    ?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    echo "<h1>Operator Logika Pada PHP <br> </h1>";

    $bil_1 = 4;
    $bil_2 = 6;
    $text_1 = "PHP";
    $text_2 = "php";

    $hasil = ($bil_1 <> $bil_2) or ($text_1 == $text_2);
    echo "<h4>=======================</h4>";

    echo $bil_1 . "<>" . $bil_2 . "or" . $text_1 . "==" . $text_2 . "Hasil = " . $hasil;



    ?>
</body>

</html>
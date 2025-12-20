<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    echo "<h1> Tipe Data Pada PHP <br> </h1>";

    $jumlah    = 5;
    $harga   = 12000;
    $total  = $jumlah * $harga;

    echo "<b>Jumlah Barang= " . $jumlah . "</b><br>";
    echo "Harga Barang= " . $harga . "<br>";
    echo "Total Belanja= " . $total . "<br>";

    ?>
</body>

</html>
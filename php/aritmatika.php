<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    echo "<h1>Aritmatika Pada PHP <br> </h1>";

    $angka_pertama = 5;
    $angka_kedua   = 12000;
    $penjumlahan   = $angka_pertama + $angka_kedua;
    $pengurangan   = $angka_pertama - $angka_kedua;
    $perkalian   = $angka_pertama * $angka_kedua;
    $pembagian   = $angka_pertama / $angka_kedua;

    $bil_1 = 4;
    $bil_2 = 6;

    $samadengan = $bil_1 == $bil_2;
    $kecildari = $bil_1 < $bil_2;
    $besardari = $bil_1 > $bil_2;

    echo "angka_pertama = " . $angka_pertama . "<br>";
    echo "angka_kedua = " . $angka_kedua . "<br>";
    echo "<h4>=======================</h4>";
    echo "penjumlahan = " . $penjumlahan . "<br>";
    echo "pengurangan = " . $pengurangan . "<br>";
    echo "perkalian = " . $perkalian . "<br>";
    echo "pembagian = " . $pembagian . "<br>";

    echo "Samadengan = " . $samadengan . "<br>";
    echo "Kecil dari = " . $kecildari . "<br>";
    echo " Besasr dari = " . $besardari . "<br>";

    ?>
</body>

</html>
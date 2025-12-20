<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Form Siswa</title>
</head>

<body>
    <h1>Tampung Data Siswa<br> </h1>
    <?php
    $ambil_nama = $_GET["nama"];
    $ambil_nim = $_GET["nim"];
    $ambil_jekel = $_GET["jekel"];
    $ambil_tempatlahir = $_GET["tempatlahir"];
    $ambil_tanggal_lahir = $_GET["tanggal_lahir"];
    $ambil_quis = $_GET["quis"];
    $ambil_tugas = $_GET["tugas"];
    $ambil_uts = $_GET["uts"];
    $ambil_uas = $_GET["uts"];

    $na = ($ambil_quis * 0.1) + ($ambil_tugas * 0.2) + ($ambil_uts * 0.3) + ($ambil_uas * 0.4);

    echo "Nama  = " . $ambil_nama . "<br>";
    echo "Nim  = " . $ambil_nim . "<br>";
    echo "Jenis Kelamin  = " . $ambil_jekel . "<br>";
    echo "Tempat Lahir  = " . $ambil_tempatlahir . "<br>";
    echo "Tanggal Lahir  = " . $ambil_tanggal_lahir . "<br>";
    echo "Nilai QUIS  = " . $ambil_quis . "<br>";
    echo "Nilai Tugas  = " . $ambil_tugas . "<br>";
    echo "Nilai UTS  = " . $ambil_uts . "<br>";
    echo "Nilai UAS  = " . $ambil_uas . "<br>";
    echo "====================<br>";
    echo "Nilai Akhir = " . $na;
    ?>
</body>

</html>
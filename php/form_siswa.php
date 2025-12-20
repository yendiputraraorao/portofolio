<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Siswa</title>
</head>

<body>
    <h1>Form Entri Data Siswa<br> </h1>
    <form action="proses.php" method="get">
        <label>Nama</label>
        <input type="text" name="nama"><br>
        <label>NIM</label>
        <input type="text" name="nim"><br>
        <label>Jenis Kelamin</label>
        <select name="jekel">
            <option value="laki-laki">Laki-Laki</option>
            <option value="perempuan">Perempuan</option>
        </select><br>
        <label>Tempat Lahir</label>
        <input type="text" name="tempatlahir"><br>
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir"><br>
        <h3>Nilai</h3>
        <label>Nilai Quis 10%</label>
        <input type="text" name="quis"><br>
        <label>Nilai Tugas 20%</label>
        <input type="text" name="tugas"><br>
        <label>Nilai UTS 30%</label>
        <input type="text" name="uts"><br>
        <label>Nilai UAS 40%</label>
        <input type="text" name="uas"><br>

        <input type="submit" value="Simpan">
        <h3>Nilai akhir =quis*10%+tugas*20%+uts*30%+uas*40%</h3>
    </form>

</body>

</html>
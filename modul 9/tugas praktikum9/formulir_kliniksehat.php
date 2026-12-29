<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Klinik Sehat</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Formulir Pendaftaran Pasien Klinik Sehat</h2>
    <form action="" method="post">
        <label>Nama Pasien</label><br>
        <input type="text" name="nama_pasien" required><br><br>

        <label>NIK</label><br>
        <input type="text" name="nik" required><br><br>

        <label>Keluhan</label><br>
        <input type="text" name="keluhan" required><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="../index.php">Kembali</a>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        include "../koneksi.php";
        $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
        $nik     = mysqli_real_escape_string($koneksi, $_POST['nik']);
        $keluhan = mysqli_real_escape_string($koneksi, $_POST['keluhan']);

        $sql = "INSERT INTO pasien_klinik (nama_pasien, nik, keluhan) VALUES ('$nama', '$nik', '$keluhan')";
        if (mysqli_query($koneksi, $sql)) {
            echo "<p>Data pasien berhasil disimpan.</p>";
        } else {
            echo "<p>Error: " . mysqli_error($koneksi) . "</p>";
        }
    }
    ?>
</body>
</html>
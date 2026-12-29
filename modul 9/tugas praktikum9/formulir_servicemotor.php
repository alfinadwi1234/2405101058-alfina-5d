<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Service Motor</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Formulir Antrian Service Motor</h2>
    <form action="" method="post">
        <label>Nama Pemilik</label><br>
        <input type="text" name="nama_pemilik" required><br><br>

        <label>No. Polisi</label><br>
        <input type="text" name="no_polisi" required><br><br>

        <label>Keluhan</label><br>
        <input type="text" name="keluhan" required><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="../index.php">Kembali</a>
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        include "../koneksi.php";
        $nama   = mysqli_real_escape_string($koneksi, $_POST['nama_pemilik']);
        $nopol  = mysqli_real_escape_string($koneksi, $_POST['no_polisi']);
        $keluhan = mysqli_real_escape_string($koneksi, $_POST['keluhan']);

        $sql = "INSERT INTO service_motor (nama_pemilik, no_polisi, keluhan) VALUES ('$nama', '$nopol', '$keluhan')";
        if (mysqli_query($koneksi, $sql)) {
            echo "<p>Data service motor berhasil disimpan.</p>";
        } else {
            echo "<p>Error: " . mysqli_error($koneksi) . "</p>";
        }
    }
    ?>
</body>
</html>
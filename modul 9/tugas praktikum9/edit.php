<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
        <h2>Update Data dari Database</h2>
        <h3>www.unipma.ac.id</h3>
    </div>
    <br/>
    <a href="index.php">Lihat Semua Data</a>

    <h3>Edit Data</h3>
    <?php
    include "koneksi.php";
    $npm = mysqli_real_escape_string($koneksi, $_GET['npm']);
    $query_mysql = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE npm='$npm'") or die(mysqli_error($koneksi));
    $data = mysqli_fetch_array($query_mysql);
    ?>
    <form action="update.php" method="post">
        <table>
            <tr>
                <td>NPM</td>
                <td><input type="text" name="npm" value="<?php echo $data['npm']; ?>" readonly></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?php echo $data['nama']; ?>" required></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $data['alamat']; ?>" required></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><input type="text" name="kelas" value="<?php echo $data['kelas']; ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Update"></td>
            </tr>
        </table>
    </form>
</body>
</html>
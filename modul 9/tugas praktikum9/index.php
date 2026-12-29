<!DOCTYPE html>
<html>
<head>
    <title>Tugas Praktikum Modul 9 - CRUD Mahasiswa</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
        <h2>Menampilkan Data dari Database (Tugas Praktikum)</h2>
        <h3>www.unipma.ac.id</h3>
    </div>
    <br/>

    <?php
    if (isset($_GET['pesan'])) {
        $pesan = $_GET['pesan'];
        if ($pesan == "input") {
            echo "<p>Data berhasil di input.</p>";
        } else if ($pesan == "update") {
            echo "<p>Data berhasil di update.</p>";
        } else if ($pesan == "hapus") {
            echo "<p>Data berhasil di hapus.</p>";
        }
    }
    ?>

    <br/>
    <a class="tombol" href="input.php">+ Tambah Data Baru</a>

    <h3>Data Mahasiswa</h3>
    <table border="1" class="table">
        <tr>
            <th>NPM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kelas</th>
            <th>Opsi</th>
        </tr>
        <?php
        include "koneksi.php";
        $query_mysql = mysqli_query($koneksi, "SELECT * FROM mahasiswa") or die(mysqli_error($koneksi));
        while ($data = mysqli_fetch_array($query_mysql)) {
        ?>
            <tr>
                <td><?php echo $data['npm']; ?></td>
                <td><?php echo $data['nama']; ?></td>
                <td><?php echo $data['alamat']; ?></td>
                <td><?php echo $data['kelas']; ?></td>
                <td>
                    <a class="edit" href="edit.php?npm=<?php echo $data['npm']; ?>">Edit</a> |
                    <a class="hapus" href="hapus.php?npm=<?php echo $data['npm']; ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
<?php
include "../koneksi.php";
$npm = mysqli_real_escape_string($koneksi, $_GET['npm']);
$q = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE npm='$npm'") or die(mysqli_error($koneksi));
$d = mysqli_fetch_array($q);
?>
<form action="edit_aksi.php" method="post">
    <input type="text" name="npm" value="<?= $d['npm']; ?>" readonly><br>
    <input type="text" name="nama" value="<?= $d['nama']; ?>" required><br>
    <input type="text" name="alamat" value="<?= $d['alamat']; ?>" required><br>
    <input type="text" name="kelas" value="<?= $d['kelas']; ?>" required><br>
    <button type="submit">Update</button>
</form>
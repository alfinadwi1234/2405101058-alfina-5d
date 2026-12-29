<?php
include "../koneksi.php";
$id = (int) $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM pasien_klinik WHERE id=$id") or die(mysqli_error($koneksi));
$d = mysqli_fetch_array($q);
?>
<form action="edit-klinik-aksi.php" method="post">
    <input type="hidden" name="id" value="<?= $d['id']; ?>">
    <input type="text" name="nama_pasien" value="<?= $d['nama_pasien']; ?>" required><br>
    <input type="text" name="nik" value="<?= $d['nik']; ?>" required><br>
    <input type="text" name="keluhan" value="<?= $d['keluhan']; ?>" required><br>
    <button type="submit">Update</button>
</form>
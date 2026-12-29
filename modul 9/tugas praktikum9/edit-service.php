<?php
include "../koneksi.php";
$id = (int) $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM service_motor WHERE id=$id") or die(mysqli_error($koneksi));
$d = mysqli_fetch_array($q);
?>
<form action="edit-service-aksi.php" method="post">
    <input type="hidden" name="id" value="<?= $d['id']; ?>">
    <input type="text" name="nama_pemilik" value="<?= $d['nama_pemilik']; ?>" required><br>
    <input type="text" name="no_polisi" value="<?= $d['no_polisi']; ?>" required><br>
    <input type="text" name="keluhan" value="<?= $d['keluhan']; ?>" required><br>
    <button type="submit">Update</button>
</form>
<?php
include "koneksi.php";

$npm = mysqli_real_escape_string($koneksi, $_GET['npm']);
mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE npm='$npm'")
    or die(mysqli_error($koneksi));

header("location:index.php?pesan=hapus");
?>
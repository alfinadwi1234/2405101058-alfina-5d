<?php
include "koneksi.php";

$npm    = mysqli_real_escape_string($koneksi, $_POST['npm']);
$nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$kelas  = mysqli_real_escape_string($koneksi, $_POST['kelas']);

mysqli_query($koneksi, "INSERT INTO mahasiswa (npm, nama, alamat, kelas) VALUES ('$npm', '$nama', '$alamat', '$kelas')")
    or die(mysqli_error($koneksi));

header("location:index.php?pesan=input");
?>
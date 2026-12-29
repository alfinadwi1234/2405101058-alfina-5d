<?php
include "../koneksi.php";
$id      = (int) $_POST['id'];
$nama    = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
$nik     = mysqli_real_escape_string($koneksi, $_POST['nik']);
$keluhan = mysqli_real_escape_string($koneksi, $_POST['keluhan']);

mysqli_query($koneksi, "UPDATE pasien_klinik SET nama_pasien='$nama', nik='$nik', keluhan='$keluhan' WHERE id=$id")
    or die(mysqli_error($koneksi));

header("location:Formulir_kliniksehat.php?pesan=update");
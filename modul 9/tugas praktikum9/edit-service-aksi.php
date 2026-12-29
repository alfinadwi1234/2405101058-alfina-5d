<?php
include "../koneksi.php";
$id      = (int) $_POST['id'];
$nama    = mysqli_real_escape_string($koneksi, $_POST['nama_pemilik']);
$nopol   = mysqli_real_escape_string($koneksi, $_POST['no_polisi']);
$keluhan = mysqli_real_escape_string($koneksi, $_POST['keluhan']);

mysqli_query($koneksi, "UPDATE service_motor SET nama_pemilik='$nama', no_polisi='$nopol', keluhan='$keluhan' WHERE id=$id")
    or die(mysqli_error($koneksi));

header("location:Formulir_Servicesmotor.php?pesan=update");
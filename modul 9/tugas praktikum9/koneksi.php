<?php
$koneksi = mysqli_connect("localhost", "root", "", "prak_mdl9");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
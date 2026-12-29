<?php
$pesan = "";

if (isset($_POST['simpan'])) {
    include __DIR__ . "/koneksi.php"; // koneksi.php satu folder dengan file ini

    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nik    = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $sql = "INSERT INTO anggota_perpus (nama, nik, alamat) VALUES ('$nama', '$nik', '$alamat')";

    if (mysqli_query($koneksi, $sql)) {
        $pesan = "Data anggota berhasil disimpan.";
    } else {
        $pesan = "Error: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Perpustakaan Kota Madiun</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Arial, sans-serif; background: #f4f4f5; color: #2b0a0a; }
        header { background: linear-gradient(135deg, #7f0000, #b91c1c); border-bottom: 6px solid #e53935;
                 color: #fff; text-align: center; padding: 40px 16px; }
        header h1 { margin: 0; font-size: 36px; }
        header p { margin: 8px 0 0; font-size: 20px; font-weight: 600; }
        form { max-width: 800px; margin: 40px auto; background: #fff; padding: 32px;
               border-radius: 14px; box-shadow: 0 6px 20px rgba(0,0,0,.08); }
        label { display: block; font-weight: 700; margin-bottom: 8px; }
        input, textarea { width: 100%; padding: 14px 16px; margin-bottom: 20px; font: inherit;
                          border: 1px solid #ccc; border-radius: 10px; }
        textarea { min-height: 120px; resize: vertical; }
        button { background: #b91c1c; color: #fff; border: 0; border-radius: 10px;
                 padding: 12px 28px; font: inherit; font-weight: 700; cursor: pointer; }
        a { margin-left: 16px; color: #b91c1c; }
        .pesan { max-width: 800px; margin: 24px auto 0; padding: 12px 16px;
                 background: #fff3cd; border-radius: 10px; }
    </style>
</head>
<body>
    <header>
        <h1>DATA PERPUSTAKAAN</h1>
        <p>Tambah Data Anggota</p>
    </header>

    <?php if ($pesan != "") { ?>
        <div class="pesan"><?= htmlspecialchars($pesan) ?></div>
    <?php } ?>

    <form action="" method="post">
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" required>

        <label for="nik">NIK</label>
        <input type="text" id="nik" name="nik" required>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" required></textarea>

        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>
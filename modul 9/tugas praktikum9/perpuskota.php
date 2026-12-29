<?php
include "koneksi.php";

$pesan = "";
if (isset($_POST['simpan'])) {
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nik    = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $sql = "INSERT INTO tb_perpuskotamadiun (nama, nik, alamat)
            VALUES ('$nama', '$nik', '$alamat')";
    if (mysqli_query($koneksi, $sql)) {
        $pesan = "Data anggota perpustakaan berhasil disimpan.";
    } else {
        $pesan = "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}

$data_perpus = mysqli_query($koneksi, "SELECT * FROM tb_perpuskotamadiun ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Kota Madiun</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .topbar-nav { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
        .nav-link { text-decoration: none; background: #e5e7eb; color: #1f2937; padding: 8px 12px; border-radius: 4px; font-size: 13px; font-weight: bold; }
        .nav-link.active { background: #1e3a5f; color: #fff; }
        .alert { background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 14px; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
        .btn-secondary { display: inline-block; text-decoration: none; background: #e5e7eb; color: #1f2937; padding: 9px 15px; border-radius: 4px; font-size: 14px; }
        .section-title { margin: 28px 0 10px; font-size: 18px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PERPUSTAKAAN KOTA MADIUN</h1>
        <p>Formulir Pendaftaran &amp; Data Anggota</p>
    </div>

    <div class="container">
        <div class="topbar-nav">
            <a class="nav-link" href="index.php">Mahasiswa</a>
            <a class="nav-link" href="formulir_kliniksehat.php">Klinik Sehat</a>
            <a class="nav-link" href="formulir_servicemotor.php">Service Motor</a>
            <a class="nav-link active" href="formulir_perpustkotamdn.php">Perpus Kota Madiun</a>
        </div>

        <div class="card">
            <?php if ($pesan !== ""): ?>
                <div class="alert"><?= htmlspecialchars($pesan); ?></div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="grid-2">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Contoh: Rina Wulandari" required>
                    </div>

                    <div class="form-group">
                        <label for="nik">NIK / No. Anggota</label>
                        <input type="text" id="nik" name="nik" placeholder="Contoh: 3577xxxxxxxxxxxx" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="text" id="alamat" name="alamat" placeholder="Contoh: Jl. Pahlawan, Madiun" required>
                </div>

                <div style="display:flex; gap:10px; margin-top:8px;">
                    <button type="submit" name="simpan">Simpan Data</button>
                    <a class="btn-secondary" href="index.php">Kembali</a>
                </div>
            </form>

            <h2 class="section-title">Daftar Anggota Terdaftar</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($data_perpus && mysqli_num_rows($data_perpus) > 0):
                        while ($row = mysqli_fetch_assoc($data_perpus)):
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['nik'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['alamat'] ?? ''); ?></td>
                            <td>
                                <a class="edit" href="edit-perpus.php?id=<?= urlencode($row['id'] ?? ''); ?>">Edit</a>
                            </td>
                        </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="5">Belum ada data anggota.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
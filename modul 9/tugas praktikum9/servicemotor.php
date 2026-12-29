<?php
include "koneksi.php";

$pesan = "";
if (isset($_POST['simpan'])) {
    $nama_pemilik = mysqli_real_escape_string($koneksi, $_POST['nama_pemilik']);
    $no_polisi    = mysqli_real_escape_string($koneksi, $_POST['no_polisi']);
    $keluhan      = mysqli_real_escape_string($koneksi, $_POST['keluhan']);

    $sql = "INSERT INTO tb_servicemotor (nama_pemilik, no_polisi, keluhan)
            VALUES ('$nama_pemilik', '$no_polisi', '$keluhan')";
    if (mysqli_query($koneksi, $sql)) {
        $pesan = "Data service motor berhasil disimpan.";
    } else {
        $pesan = "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}

$data_service = mysqli_query($koneksi, "SELECT * FROM tb_servicemotor ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Motor - Antrian &amp; Data</title>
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
        <h1>SERVICE MOTOR</h1>
        <p>Formulir Antrian &amp; Data Servis</p>
    </div>

    <div class="container">
        <div class="topbar-nav">
            <a class="nav-link" href="index.php">Mahasiswa</a>
            <a class="nav-link" href="formulir_kliniksehat.php">Klinik Sehat</a>
            <a class="nav-link active" href="formulir_servicemotor.php">Service Motor</a>
            <a class="nav-link" href="formulir_perpustkotamdn.php">Perpus Kota Madiun</a>
        </div>

        <div class="card">
            <?php if ($pesan !== ""): ?>
                <div class="alert"><?= htmlspecialchars($pesan); ?></div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="grid-2">
                    <div class="form-group">
                        <label for="nama_pemilik">Nama Pemilik</label>
                        <input type="text" id="nama_pemilik" name="nama_pemilik" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="form-group">
                        <label for="no_polisi">No. Polisi</label>
                        <input type="text" id="no_polisi" name="no_polisi" placeholder="Contoh: AE 1234 XY" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="keluhan">Keluhan / Jenis Servis</label>
                    <input type="text" id="keluhan" name="keluhan" placeholder="Contoh: Ganti oli &amp; cek rem" required>
                </div>

                <div style="display:flex; gap:10px; margin-top:8px;">
                    <button type="submit" name="simpan">Simpan Data</button>
                    <a class="btn-secondary" href="index.php">Kembali</a>
                </div>
            </form>

            <h2 class="section-title">Daftar Antrian Servis</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pemilik</th>
                        <th>No. Polisi</th>
                        <th>Keluhan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($data_service && mysqli_num_rows($data_service) > 0):
                        while ($row = mysqli_fetch_assoc($data_service)):
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_pemilik'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['no_polisi'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['keluhan'] ?? ''); ?></td>
                            <td>
                                <a class="edit" href="edit-service.php?id=<?= urlencode($row['id'] ?? ''); ?>">Edit</a>
                            </td>
                        </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="5">Belum ada data servis.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
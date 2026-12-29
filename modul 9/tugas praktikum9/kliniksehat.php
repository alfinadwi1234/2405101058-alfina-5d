<?php
include "koneksi.php";

$pesan = "";
if (isset($_POST['simpan'])) {
    $nama_pasien   = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
    $tgl_lahir     = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $no_hp         = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

    $sql = "INSERT INTO tb_kliniksehat (nama_pasien, tgl_lahir, jenis_kelamin, no_hp)
            VALUES ('$nama_pasien', '$tgl_lahir', '$jenis_kelamin', '$no_hp')";
    if (mysqli_query($koneksi, $sql)) {
        $pesan = "Data pasien berhasil disimpan.";
    } else {
        $pesan = "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}

$data_pasien = mysqli_query($koneksi, "SELECT * FROM tb_kliniksehat ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Sehat - Pendaftaran Pasien</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .topbar-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }
        .nav-link {
            text-decoration: none;
            background: #e5e7eb;
            color: #1f2937;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
        }
        .nav-link.active {
            background: #1e3a5f;
            color: #fff;
        }
        .alert {
            background: #ecfdf5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
        }
        .btn-secondary {
            display: inline-block;
            text-decoration: none;
            background: #e5e7eb;
            color: #1f2937;
            padding: 9px 15px;
            border-radius: 4px;
            font-size: 14px;
        }
        .section-title {
            margin: 28px 0 10px;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>KLINIK SEHAT</h1>
        <p>Formulir Pendaftaran &amp; Data Pasien</p>
    </div>

    <div class="container">
        <div class="topbar-nav">
            <a class="nav-link" href="index.php">Mahasiswa</a>
            <a class="nav-link active" href="formulir_kliniksehat.php">Klinik Sehat</a>
            <a class="nav-link" href="formulir_servicemotor.php">Service Motor</a>
            <a class="nav-link" href="formulir_perpustkotamdn.php">Perpus Kota Madiun</a>
        </div>

        <div class="card">
            <?php if ($pesan !== ""): ?>
                <div class="alert"><?= htmlspecialchars($pesan); ?></div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="grid-2">
                    <div class="form-group">
                        <label for="nama_pasien">Nama Pasien</label>
                        <input type="text" id="nama_pasien" name="nama_pasien" placeholder="Contoh: Andi Pamungkas" required>
                    </div>

                    <div class="form-group">
                        <label for="tgl_lahir">Tanggal Lahir</label>
                        <input type="date" id="tgl_lahir" name="tgl_lahir" required>
                    </div>

                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="no_hp">No. HP</label>
                        <input type="text" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx" required>
                    </div>
                </div>

                <div style="display:flex; gap:10px; margin-top:8px;">
                    <button type="submit" name="simpan">Simpan Data</button>
                    <a class="btn-secondary" href="index.php">Kembali</a>
                </div>
            </form>

            <h2 class="section-title">Daftar Pasien Terdaftar</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pasien</th>
                        <th>Tgl Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($data_pasien && mysqli_num_rows($data_pasien) > 0):
                        while ($row = mysqli_fetch_assoc($data_pasien)):
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_pasien']); ?></td>
                            <td><?= htmlspecialchars($row['tgl_lahir']); ?></td>
                            <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
                            <td><?= htmlspecialchars($row['no_hp']); ?></td>
                            <td>
                                <a class="edit" href="edit-klinik.php?id=<?= urlencode($row['id']); ?>">Edit</a>
                            </td>
                        </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="6">Belum ada data pasien.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php
include 'koneksi.php';

// Ambil NPM dari URL
if (!isset($_GET['npm']) && !isset($_POST['npm_lama'])) {
    header("Location: index.php");
    exit;
}

// Proses UPDATE saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $npm_lama = $_POST['npm_lama'];
    $npm      = $_POST['npm'];
    $nama     = $_POST['nama'];
    $alamat   = $_POST['alamat'];
    $kelas    = $_POST['kelas'];

    $stmt = mysqli_prepare($conn, "UPDATE mahasiswa SET npm = ?, nama = ?, alamat = ?, kelas = ? WHERE npm = ?");
    mysqli_stmt_bind_param($stmt, "sssss", $npm, $nama, $alamat, $kelas, $npm_lama);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}

// Ambil data mahasiswa yang akan diedit
$npm_get = $_GET['npm'];
$stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE npm = ?");
mysqli_stmt_bind_param($stmt, "s", $npm_get);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
</head>
<body>
    <h2>Edit Data Mahasiswa</h2>
    <form action="edit.php" method="POST">
        <!-- Menyimpan NPM asli sebagai patokan WHERE -->
        <input type="hidden" name="npm_lama" value="<?= htmlspecialchars($data['npm']); ?>">

        <label>NPM:</label><br>
        <input type="text" name="npm" value="<?= htmlspecialchars($data['npm']); ?>" required><br><br>

        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required><br><br>

        <label>Alamat:</label><br>
        <input type="text" name="alamat" value="<?= htmlspecialchars($data['alamat']); ?>" required><br><br>

        <label>Kelas:</label><br>
        <input type="text" name="kelas" value="<?= htmlspecialchars($data['kelas']); ?>" required><br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>
<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Motor</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f4f4f4;
            color: #333;
        }
        .header {
            background-color: #6b0000;
            color: #ffffff;
            text-align: center;
            padding: 40px 20px;
        }
        .header h1 {
            font-size: 28px;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        .header h3 {
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 4px;
        }
        .header p {
            font-size: 13px;
            color: #e0d0d0;
        }
        .container {
            max-width: 1100px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .container h2 {
            font-size: 20px;
            color: #222;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        thead tr {
            background-color: #6b0000;
            color: #ffffff;
            text-align: left;
        }
        th, td {
            padding: 12px 15px;
        }
        tbody tr:nth-child(even) {
            background-color: #f9eded;
        }
        tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }
        tbody tr:hover {
            background-color: #f1dede;
        }
        tbody tr {
            border-bottom: 1px solid #e5d5d5;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>SERVICE MOTOR</h1>
        <h3>Informasi Data Servis Pelanggan</h3>
        <p>Pelayanan Perawatan & Perbaikan Kendaraan</p>
    </div>

    <div class="container">
        <h2>Daftar Data Servis Motor</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Pelanggan</th>
                    <th>No. Polisi</th>
                    <th>Merk Motor</th>
                    <th>Jenis Servis</th>
                    <th>No. HP</th>
                    <th>Keluhan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM tb_servicesmotor");
                while ($row = mysqli_fetch_assoc($query)) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_pelanggan']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['no_polisi']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['merk_motor']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jenis_servis']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['no_hp']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['keluhan']) . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>
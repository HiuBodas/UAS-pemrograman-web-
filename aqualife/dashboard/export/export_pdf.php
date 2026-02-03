<?php
session_start();
include "../../config/database.php";

if (!isset($_SESSION['user'])) {
    die("Akses ditolak");
}

$userId = $_SESSION['user']['id'];
$query = mysqli_query($conn, "SELECT * FROM fish WHERE user_id=$userId");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perkembangbiakan Ikan</title>
    <style>
        body {
            font-family: Arial;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            font-size: 12px;
        }
        th {
            background: #eee;
        }
        @media print {
            button {
                display: none;
            }
        }
    </style>
</head>
<body>

<button onclick="window.print()">Cetak / Simpan PDF</button>

<h2>Laporan Data Perkembangbiakan Ikan</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama Ikan</th>
        <th>Jenis</th>
        <th>Deskripsi</th>
        <th>Tanggal</th>
    </tr>

    <?php $no=1; while ($row = mysqli_fetch_assoc($query)): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['type'] ?></td>
        <td><?= $row['description'] ?></td>
        <td><?= $row['created_at'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<p style="margin-top:40px;text-align:center">
© 23552011428_Khoirul Umam_223CNS-B_UASWEB1
</p>

</body>
</html>

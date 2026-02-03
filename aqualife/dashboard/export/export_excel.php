<?php
session_start();
include "../../config/database.php";

if (!isset($_SESSION['user'])) {
    die("Akses ditolak");
}

$userId = $_SESSION['user']['id'];
$query = mysqli_query($conn, "SELECT * FROM fish WHERE user_id=$userId");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=data_perkembangbiakan_ikan.xls");
?>

<table border="1">
    <tr>
        <th>No</th>
        <th>Nama Ikan</th>
        <th>Jenis Perkembangbiakan</th>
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

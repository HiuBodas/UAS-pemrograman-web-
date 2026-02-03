<?php
session_start();
include "../../config/database.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$userId = $_SESSION['user']['id'];
$data = mysqli_query($conn, "SELECT * FROM fish WHERE user_id='$userId'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Ikan | AquaLife</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<!-- TOP BAR -->
<header class="topbar">
    <div class="brand">
        <span>AquaLife</span>
    </div>
    <div class="nav">
        <a href="../index.php" class="btn-outline">Dashboard</a>
        <a href="create.php" class="btn-primary">Tambah Data</a>
        <a href="../../auth/logout.php" class="btn-outline">Logout</a>
    </div>
</header>

<div class="container">

    <h3>Data Perkembangbiakan Ikan</h3>
    <p>
        Berikut adalah data ikan yang telah ditambahkan oleh pengguna.
        Data mencakup nama ikan, jenis perkembangbiakan, serta keterangan singkat.
    </p>

    <div class="card">
        <table width="100%" cellpadding="12" cellspacing="0">
            <thead>
                <tr style="background:#f0f4f8">
                    <th width="5%">No</th>
                    <th>Nama Ikan</th>
                    <th width="15%">Jenis</th>
                    <th>Keterangan</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php if (mysqli_num_rows($data) == 0): ?>
                <tr>
                    <td colspan="5" align="center">
                        Belum ada data ikan yang ditambahkan.
                    </td>
                </tr>
            <?php endif; ?>

            <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= $row['type'] ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-outline">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>"
                           class="btn-outline"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>

            </tbody>
        </table>
    </div>

</div>

<footer>
© 23552011428_Khoirul Umam_223CNS-B_UASWEB1
</footer>

</body>
</html>

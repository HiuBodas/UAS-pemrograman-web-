<?php
session_start();
include "../../config/database.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../../auth/login.php");
    exit;
}

if ($_POST) {
    $name = trim($_POST['name']);
    $type = $_POST['type'];
    $desc = trim($_POST['description']);
    $user_id = $_SESSION['user']['id'];

    mysqli_query($conn,
        "INSERT INTO fish (user_id, name, type, description)
         VALUES ('$user_id', '$name', '$type', '$desc')"
    );

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Ikan | AquaLife</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="brand"><span>AquaLife</span></div>
    <div class="nav">
        <a href="index.php" class="btn-outline">Kembali</a>
    </div>
</header>

<div class="container">
    <h3>Tambah Data Ikan</h3>

    <div class="card">
        <form method="POST">

            <label>Nama Ikan</label>
            <input type="text" name="name" placeholder="Contoh: Ikan Guppy" required>

            <label>Jenis Perkembangbiakan</label>
            <select name="type" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="Ovipar">Ovipar</option>
                <option value="Vivipar">Vivipar</option>
            </select>

            <label>Keterangan</label>
            <textarea name="description" rows="4"
                placeholder="Deskripsi singkat tentang ikan dan cara berkembang biaknya"></textarea>

            <br>
            <button type="submit" class="btn-primary">Simpan Data</button>
        </form>
    </div>
</div>

<footer>
© 23552011428_Khoirul Umam_223CNS-B_UASWEB1
</footer>

</body>
</html>

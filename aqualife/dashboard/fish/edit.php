<?php
session_start();
include "../../config/database.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user']['id'];

$data = mysqli_query($conn,
    "SELECT * FROM fish WHERE id='$id' AND user_id='$user_id'"
);
$fish = mysqli_fetch_assoc($data);

if (!$fish) {
    header("Location: index.php");
    exit;
}

if ($_POST) {
    $name = trim($_POST['name']);
    $type = $_POST['type'];
    $desc = trim($_POST['description']);

    mysqli_query($conn,
        "UPDATE fish SET
            name='$name',
            type='$type',
            description='$desc'
         WHERE id='$id' AND user_id='$user_id'"
    );

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Ikan | AquaLife</title>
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
    <h3>Edit Data Ikan</h3>

    <div class="card">
        <form method="POST">

            <label>Nama Ikan</label>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($fish['name']) ?>" required>

            <label>Jenis Perkembangbiakan</label>
            <select name="type" required>
                <option value="Ovipar" <?= $fish['type']=='Ovipar'?'selected':'' ?>>Ovipar</option>
                <option value="Vivipar" <?= $fish['type']=='Vivipar'?'selected':'' ?>>Vivipar</option>
            </select>

            <label>Keterangan</label>
            <textarea name="description" rows="4"><?= htmlspecialchars($fish['description']) ?></textarea>

            <br>
            <button type="submit" class="btn-primary">Update Data</button>
        </form>
    </div>
</div>

<footer>
© 23552011428_Khoirul Umam_223CNS-B_UASWEB1
</footer>

</body>
</html>

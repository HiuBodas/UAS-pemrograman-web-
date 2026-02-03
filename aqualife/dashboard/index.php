<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLogin = isset($_SESSION['user']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>AquaLife</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="brand">
        <span>AquaLife</span>
    </div>

    <div class="nav">
        <?php if ($isLogin): ?>
            <span class="user">
                Halo, <?= htmlspecialchars($_SESSION['user']['name']); ?>
            </span>
            <a href="fish/index.php" class="btn-outline">Data Ikan</a>
            <a href="../auth/logout.php" class="btn-outline">Logout</a>
        <?php else: ?>
            <a href="../auth/login.php" class="btn-outline">Login</a>
            <a href="../auth/register.php" class="btn-primary">Register</a>
        <?php endif; ?>
    </div>
</header>

<section class="hero">
    <h1>Belajar Dunia Perikanan</h1>
    <p>
        Media edukasi interaktif mengenai perkembangbiakan ikan air tawar
        serta dasar-dasar perawatan akuarium.
    </p>
</section>

<div class="container">

    <!-- INFORMASI UMUM -->
    <h3>Informasi Umum</h3>
    <div class="grid">
        <div class="card">
            <h4>Jenis Perkembangbiakan</h4>
            <p>Ovipar dan Vivipar</p>
        </div>
        <div class="card">
            <h4>Ruang Lingkup</h4>
            <p>Ikan air tawar dan akuarium</p>
        </div>
        <div class="card">
            <h4>Tujuan Aplikasi</h4>
            <p>Edukasi dan pengelolaan data ikan</p>
        </div>
    </div>

    <br>

    <!-- STATISTIK EDUKASI (GUEST & LOGIN) -->
    <h3>Statistik Edukasi</h3>
    <div class="grid">
        <div class="card">
            <h4>Ikan Ovipar</h4>
            <p>15+ jenis ikan bertelur</p>
        </div>
        <div class="card">
            <h4>Ikan Vivipar</h4>
            <p>8+ jenis ikan melahirkan</p>
        </div>
        <div class="card">
            <h4>Total Materi</h4>
            <p>Artikel & data edukasi</p>
        </div>
    </div>

    <br>

    <!-- EDUKASI -->
    <h3>Materi Edukasi</h3>
    <div class="grid">

        <div class="card">
            <a href="ovipar.php">
                <img src="../assets/img/ovipar.jpg" alt="Ikan Ovipar">
                <h4>Ovipar</h4>
            </a>
            <p>
                Perkembangbiakan ikan dengan cara bertelur, di mana embrio
                berkembang di luar tubuh induk.
            </p>
        </div>

        <div class="card">
            <a href="vivipar.php">
                <img src="../assets/img/vivipar.jpg" alt="Ikan Vivipar">
                <h4>Vivipar</h4>
            </a>
            <p>
                Perkembangbiakan ikan dengan cara melahirkan, di mana embrio
                berkembang di dalam tubuh induk.
            </p>
        </div>

    </div>

    <br>

    <!-- PREVIEW DATA (KHUSUS GUEST) -->
    <?php if (!$isLogin): ?>
    <h3>Contoh Data Ikan</h3>
    <div class="card">
        <table>
            <tr>
                <th>Nama Ikan</th>
                <th>Jenis</th>
                <th>Keterangan</th>
            </tr>
            <tr>
                <td>Ikan Mas</td>
                <td>Ovipar</td>
                <td>Bertelur di perairan tawar</td>
            </tr>
            <tr>
                <td>Ikan Guppy</td>
                <td>Vivipar</td>
                <td>Melahirkan anak hidup</td>
            </tr>
        </table>
        <p style="margin-top:10px;font-size:13px;color:#666">
            * Login diperlukan untuk mengelola dan mengekspor data
        </p>
    </div>
    <?php endif; ?>

    <br>

    <!-- EXPORT DATA (KHUSUS LOGIN) -->
    <?php if ($isLogin): ?>
    <h3>Export Data Perkembangbiakan Ikan</h3>
    <div class="grid">
        <div class="card">
            <h4>Export PDF</h4>
            <p>Unduh laporan data ikan dalam format PDF.</p>
            <a href="export/export_pdf.php" class="btn-outline">Export PDF</a>
        </div>
        <div class="card">
            <h4>Export Excel</h4>
            <p>Unduh data ikan untuk pengolahan lanjutan.</p>
            <a href="export/export_excel.php" class="btn-primary">Export Excel</a>
        </div>
    </div>
    <?php endif; ?>

    <br>

    <!-- CTA GUEST -->
    <?php if (!$isLogin): ?>
    <div class="card">
        <h3>Kelola Data Ikan Anda</h3>
        <p>
            Dengan login, Anda dapat menambahkan, mengedit, menghapus,
            serta mengekspor data perkembangbiakan ikan.
        </p>
        <a href="../auth/login.php" class="btn-primary">Login Sekarang</a>
        <a href="../auth/register.php" class="btn-outline">Daftar Akun</a>
    </div>
    <?php endif; ?>

</div>

<footer>
© 23552011428_Khoirul Umam_223CNS-B_UASWEB1
</footer>

</body>
</html>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../config/database.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email && $password) {

        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {

            // SESSION WAJIB ADA ID
            $_SESSION['user'] = [
                'id'    => $user['id'],
                'name'  => $user['name'],
                'email' => $user['email']
            ];

            header("Location: ../dashboard/index.php");
            exit;

        } else {
            $error = "Email atau password salah!";
        }

    } else {
        $error = "Semua field wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | AquaLife</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="brand">AquaLife</div>
</header>

<div class="container">
    <div class="card" style="max-width:420px;margin:auto">
        <h2 style="margin-bottom:15px">Login AquaLife</h2>

        <?php if ($error): ?>
            <div style="background:#f8d7da;color:#842029;padding:10px;border-radius:6px;margin-bottom:12px">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button class="btn-primary" style="width:100%;margin-top:15px">
                Login
            </button>
        </form>

        <p style="margin-top:15px;text-align:center">
            Belum punya akun?
            <a href="register.php">Register</a>
        </p>
    </div>
</div>

<footer>
© 23552011428_Khoirul Umam_223CNS-B_UASWEB1
</footer>

</body>
</html>

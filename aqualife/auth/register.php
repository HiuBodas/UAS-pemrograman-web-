<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../config/database.php";

$error = "";

if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn,
        "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        mysqli_query($conn,
            "INSERT INTO users (name,email,password)
             VALUES ('$name','$email','$password')");

        $_SESSION['user'] = [
            'name' => $name,
            'email' => $email
        ];

        header("Location: ../dashboard/index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | AquaLife</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="brand"><span>AquaLife</span></div>
</header>

<div class="container">
    <div class="card" style="max-width:420px;margin:auto">
        <h2>Register AquaLife</h2>

        <?php if ($error): ?>
            <p style="color:red"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">
            <input name="name" placeholder="Nama Lengkap" required
                   style="width:100%;padding:10px;margin:8px 0">

            <input type="email" name="email" placeholder="Email" required
                   style="width:100%;padding:10px;margin:8px 0">

            <input type="password" name="password" placeholder="Password" required
                   style="width:100%;padding:10px;margin:8px 0">

            <button class="btn-primary" style="width:100%">Register</button>
        </form>

        <p style="margin-top:15px">
            Sudah punya akun?
            <a href="login.php">Login</a>
        </p>
    </div>
</div>

<footer>
© 23552011428_Khoirul Umam_223CNS-B_UASWEB1
</footer>

</body>
</html>

<?php
session_start();
include "../../config/database.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user']['id'];

mysqli_query($conn,
    "DELETE FROM fish WHERE id='$id' AND user_id='$user_id'"
);

header("Location: index.php");
exit;

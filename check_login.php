<?php
session_start();

$admin_user = "mkeg";
$admin_pass = "kerim4344";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == $admin_user && $password == $admin_pass) {
        
        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $admin_user;
        
        header("location: admin.php");
        exit;

    } else {
        header("location: login.php?error=1");
        exit;
    }
} else {
    header("location: index.php");
    exit;
}
?>
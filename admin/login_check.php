<?php
session_start();
$admin_username = 'admin';
$admin_password = '4321';
if($_POST['username'] === $admin_username && $_POST['password'] === $admin_password){
    $_SESSION['admin_logged_in'] = true;
    header("Location: dashboard.php");
    }else{
        echo "Login failed!";
    }
?>
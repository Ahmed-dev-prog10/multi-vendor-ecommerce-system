<?php
session_start();
require_once "func/config.php";

$email = $_POST['email'];
$pass  = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($pass, $user['password'])){

    if($user['status'] != 'active'){
        die("Account not active");
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role']    = $user['role'];

    // Redirect حسب النوع
    if($user['role'] == 'vendor'){
        header("Location: vendor/vendor_index.php");
    } else {
        header("Location: index.php");
    }

}else{
    die("Invalid login data");
}

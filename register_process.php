<?php
require_once "func/config.php";

$name     = $_POST['name'];
$email    = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role     = $_POST['role']; // buyer | vendor

$stmt = $conn->prepare("
    INSERT INTO users (name,email,password,role,status)
    VALUES (?,?,?,?,?)
");

$status = ($role == 'vendor') ? 'pending' : 'active';

$stmt->execute([$name,$email,$password,$role,$status]);

header("Location: login.php?success=1");

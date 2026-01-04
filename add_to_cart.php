<?php
require_once "func/config.php";
session_start();

$sid = session_id();
$product = $_POST['product_id'];
$qty = $_POST['qty'];

$stmt = $conn->prepare("
INSERT INTO cart (session_id,product_id,qty)
VALUES (?,?,?)
ON DUPLICATE KEY UPDATE qty = qty + VALUES(qty)
");
$stmt->execute([$sid,$product,$qty]);

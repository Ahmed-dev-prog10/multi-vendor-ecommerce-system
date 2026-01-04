<?php
session_start();
require_once "func/config.php";

if(!isset($_GET['id'])) exit;

$order_id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT oi.*, p.name, p.main_image
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table class="table">
    <thead>
        <tr>
            <th>Product</th>
            <th>Image</th>
            <th>Qty</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($items as $i): ?>
        <tr>
            <td><?= htmlspecialchars($i['name']) ?></td>
            <td>
                <?php if($i['main_image']): ?>
                    <img src="admin/<?= $i['main_image'] ?>" class="product-img">
                <?php else: ?>
                    No Image
                <?php endif; ?>
            </td>
            <td><?= $i['quantity'] ?></td>
            <td><?= number_format($i['price']) ?> EGP</td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

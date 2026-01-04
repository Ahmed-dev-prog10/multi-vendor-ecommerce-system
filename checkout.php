<?php
require_once "func/config.php";
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$user_id = $_SESSION['user_id'];

// التعامل مع Place Order
if(isset($_POST['place_order']) && !empty($cart)){
    $total_price = 0;
    $valid = true;
    $items = [];

    foreach($cart as $product_id => $qty){
        $stmt = $conn->prepare("SELECT id, name, base_price, stock FROM products WHERE id=?");
        $stmt->execute([$product_id]);
        $prod = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$prod || $prod['stock'] < $qty){
            $valid = false;
            $error_msg = "Product {$prod['name']} does not have enough stock.";
            break;
        }

        $items[] = [
            'id' => $prod['id'],
            'qty' => $qty,
            'price' => $prod['base_price']
        ];

        $total_price += $prod['base_price'] * $qty;
    }

    if($valid){
        // إنشاء الطلب
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status, created_at) VALUES (?,?, 'pending', NOW())");
        $stmt->execute([$user_id, $total_price]);
        $order_id = $conn->lastInsertId();

        // إضافة كل منتج في order_items وتقليل الستوك
        foreach($items as $item){
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
            $stmt->execute([$order_id, $item['id'], $item['qty'], $item['price']]);

            // تقليل الستوك
            $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id=?");
            $stmt->execute([$item['qty'], $item['id']]);
        }

        // مسح الكارت
        unset($_SESSION['cart']);
        $_SESSION['cart_msg'] = "Order placed successfully!";
        header("Location: checkout.php?success=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/fontawesome.min.css">
<script src="js/sweetalert2.all.min.js"></script>
</head>
<body class="p-4">

<a href="cart.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Back to Cart</a>

<h2>Checkout</h2>

<?php if(!empty($cart)): ?>
<table class="table table-bordered">
<thead>
<tr>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Subtotal</th>
</tr>
</thead>
<tbody>
<?php 
$total = 0;
foreach($cart as $product_id => $qty):
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$product_id]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);
    $subtotal = $p['base_price'] * $qty;
    $total += $subtotal;
?>
<tr>
<td><?= htmlspecialchars($p['name']) ?></td>
<td><?= number_format($p['base_price'],2) ?> EGP</td>
<td><?= $qty ?></td>
<td><?= number_format($subtotal,2) ?> EGP</td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="3" class="text-end"><strong>Total</strong></td>
<td><strong><?= number_format($total,2) ?> EGP</strong></td>
</tr>
</tbody>
</table>

<form method="post">
<button type="submit" name="place_order" class="btn btn-success w-100">Place Order</button>
</form>

<?php else: ?>
<p>Your cart is empty.</p>
<?php endif; ?>

<?php if(isset($error_msg)): ?>
<script>
Swal.fire('Error','<?= $error_msg ?>','error');
</script>
<?php endif; ?>

<?php if(isset($_GET['success'])): ?>
<script>
Swal.fire({
    title: 'Success',
    text: 'Order placed successfully!',
    icon: 'success'
}).then(() => {
    window.location.href = 'cart.php';
});
</script>
<?php endif; ?>

</body>
</html>

<?php
session_start();
require_once "func/config.php";

// زر Go Shopping دايمًا
$goShoppingBtn = '<a href="index.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Go Shopping</a>';

// حذف منتج
if(isset($_GET['remove'])){
    $pid = $_GET['remove'];
    unset($_SESSION['cart'][$pid]);
    header("Location: cart.php");
    exit;
}

// تعديل الكمية
if(isset($_POST['update_cart'])){
    foreach($_POST['qty'] as $pid => $q){
        if($q <= 0){
            unset($_SESSION['cart'][$pid]);
        } else {
            $_SESSION['cart'][$pid] = $q;
        }
    }
    header("Location: cart.php");
    exit;
}

// جلب بيانات المنتجات الموجودة في الكارت
$products_in_cart = [];
$total = 0;
if(!empty($_SESSION['cart'])){
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    $products_in_cart = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shopping Cart</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/fontawesome.min.css">
<link rel="stylesheet" href="css/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container mt-5">

<h2>Your Cart</h2>

<?= $goShoppingBtn ?>

<?php if(empty($products_in_cart)): ?>
<p>Your cart is empty.</p>
<?php else: ?>
<form method="post">
<table class="table table-bordered align-middle">
<tr>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Subtotal</th>
<th>Action</th>
</tr>

<?php foreach($products_in_cart as $p): 
    $qty = $_SESSION['cart'][$p['id']];
    $subtotal = $p['base_price'] * $qty;
    $total += $subtotal;

    // صورة المنتج
    $img = $p['main_image'] ?? 'placeholder.png';
?>
<tr>
<td>
    <img src="admin/<?= htmlspecialchars($img) ?>" alt="" width="50" height="50" class="me-2">
    <?= htmlspecialchars($p['name']) ?>
</td>
<td><?= number_format($p['base_price']) ?> EGP</td>
<td>
  <input type="number" name="qty[<?= $p['id'] ?>]" value="<?= $qty ?>" min="1" class="form-control" style="width:80px">
</td>
<td><?= number_format($subtotal) ?> EGP</td>
<td>
  <a href="cart.php?remove=<?= $p['id'] ?>" class="btn btn-danger btn-sm">Remove</a>
</td>
</tr>
<?php endforeach; ?>

<tr>
<td colspan="3" class="text-end"><strong>Total</strong></td>
<td colspan="2"><strong><?= number_format($total) ?> EGP</strong></td>
</tr>
</table>

<button type="submit" name="update_cart" class="btn btn-success">Update Cart</button>
<a href="checkout.php" class="btn btn-primary">Checkout</a>
</form>
<?php endif; ?>

</div>
</body>
</html>

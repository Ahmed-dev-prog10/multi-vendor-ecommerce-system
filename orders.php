<?php
session_start();
require_once "func/config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['role'] !== 'buyer'){
    header("Location: index.php");
    exit;
}

// جلب الطلبات
$stmt = $conn->prepare("
    SELECT *
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/fontawesome.min.css" rel="stylesheet">

<style>
.product-img{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:5px;
}
</style>
</head>

<body>

<div class="container my-5">

    <h3 class="mb-4">
        <i class="fas fa-shopping-bag me-2"></i>
        My Orders
    </h3>

    <a href="cart.php" class="btn btn-secondary mb-3">
        <i class="fas fa-arrow-left me-1"></i> Back to Cart
    </a>

<?php if(empty($orders)): ?>

    <div class="alert alert-info">You have no orders yet.</div>

<?php else: ?>

<div class="table-responsive">
<table class="table table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>#Order</th>
            <th>Date</th>
            <th>Total</th>
            <th>Status</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>

<?php foreach($orders as $o): ?>
<tr>
    <td>#<?= $o['id'] ?></td>
    <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
    <td><?= number_format($o['total_price']) ?> EGP</td>

    <td>
        <?php
        switch($o['status']){
            case 'pending':   $cls='warning'; break;
            case 'paid':      $cls='info'; break;
            case 'shipped':   $cls='primary'; break;
            case 'delivered': $cls='success'; break;
            default:          $cls='secondary';
        }
        ?>
        <span class="badge bg-<?= $cls ?>">
            <?= ucfirst($o['status']) ?>
        </span>
    </td>

    <td>
        <button class="btn btn-sm btn-outline-dark view-order"
                data-id="<?= $o['id'] ?>">
            View
        </button>
    </td>
</tr>
<?php endforeach; ?>

    </tbody>
</table>
</div>

<?php endif; ?>

</div>

<!-- ✅ MODAL واحد فقط -->
<div class="modal fade" id="orderModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="orderTitle"></h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="orderBody">
        <!-- ajax content -->
      </div>

    </div>
  </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.view-order').forEach(btn => {
    btn.addEventListener('click', () => {

        let orderId = btn.dataset.id;

        fetch('order_details.php?id=' + orderId)
            .then(res => res.text())
            .then(html => {
                document.getElementById('orderTitle').innerText = 'Order #' + orderId;
                document.getElementById('orderBody').innerHTML = html;
                new bootstrap.Modal(document.getElementById('orderModal')).show();
            });

    });
});
</script>

</body>
</html>

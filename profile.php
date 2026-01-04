<?php
session_start();
require_once "func/config.php";

/* حماية الصفحة */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

/* جلب بيانات المستخدم */
$stmt = $conn->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile | Fashion Store</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/fontawesome.min.css">
<link rel="stylesheet" href="css/sweetalert2.min.css">
 
<style>
.profile-card{
    max-width:700px;
    margin:auto;
    margin-top:40px;
}
.avatar{
    width:90px;
    height:90px;
    border-radius:50%;
    background:#000;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
    margin:auto;
}
</style>
</head>

<body>

<div class="container">

    <div class="card profile-card shadow-sm">
        <div class="card-body text-center">

            <!-- Avatar -->
            <div class="avatar mb-3">
                <?= strtoupper(substr($user['name'],0,1)) ?>
            </div>

            <h4><?= htmlspecialchars($user['name']) ?></h4>
            <p class="text-muted mb-2"><?= htmlspecialchars($user['email']) ?></p>

            <!-- Role -->
            <span class="badge bg-dark mb-3">
                <?= ucfirst($user['role']) ?>
            </span>

            <!-- Status -->
            <div class="mt-2">
                <span class="badge bg-<?= $user['status']=='active'?'success':($user['status']=='pending'?'warning':'danger') ?>">
                    <?= ucfirst($user['status']) ?>
                </span>
            </div>

            <hr>

            <!-- Actions -->
            <?php if($user['role'] == 'vendor'): ?>
                <a href="vendor/vendor_index.php" class="btn btn-outline-dark w-100 mb-2">
                    <i class="fas fa-store me-2"></i> Vendor Dashboard
                </a>
            <?php else: ?>
                <a href="orders.php" class="btn btn-outline-dark w-100 mb-2">
                    <i class="fas fa-shopping-bag me-2"></i> My Orders
                </a>
            <?php endif; ?>

            <a href="logout.php" class="btn btn-danger w-100">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>

        </div>
    </div>

</div>

<!-- SweetAlert Status Messages -->
<?php if($user['role']=='vendor' && $user['status']=='pending'): ?>
<script>
Swal.fire({
    icon: 'info',
    title: 'في انتظار موافقة الأدمن',
    text: 'سيتم تفعيل حسابك كبائع بعد المراجعة',
});
</script>
<?php endif; ?>

<?php if($user['status']=='rejected'): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'تم رفض الحساب',
    text: 'برجاء التواصل مع الدعم',
});
</script>
<?php endif; ?>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/sweetalert2.all.min.js"></script>
</body>
</html>

<?php
session_start();
include "func/config.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

/* جلب كل الكاتيجوري للدروب داون */
$cats = $conn->query("SELECT name, slug FROM categories")->fetchAll(PDO::FETCH_ASSOC);

/* التأكد من وجود slug */
if (!isset($_GET['slug'])) die("Category not found");
$slug = $_GET['slug'];

/* جلب الكاتيجوري الحالية */
$stmt = $conn->prepare("SELECT * FROM categories WHERE slug = ?");
$stmt->execute([$slug]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$category) die("Category not found");

/* ADD TO CART */
if (isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $qty = max(1, (int)$_POST['qty']);

    $stock = $conn->prepare("SELECT stock FROM products WHERE id=?");
    $stock->execute([$product_id]);
    $stock = (int)$stock->fetchColumn();

    if ($stock > 0) {
        $_SESSION['cart'][$product_id] = min(
            ($_SESSION['cart'][$product_id] ?? 0) + $qty,
            $stock
        );
        $_SESSION['cart_msg'] = "Product added to cart";
    }

    header("Location: category.php?slug=".$slug);
    exit;
}

/* جلب المنتجات */
$stmt = $conn->prepare("
    SELECT p.*, c.name AS category_name, b.name AS brand_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN brands b ON p.brand_id = b.id
    WHERE p.category_id = ?
    AND p.status = 'approved'
");
$stmt->execute([$category['id']]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
/* Product Images */
foreach ($products as &$product) {
    $imgStmt = $conn->prepare("
        SELECT image_path FROM product_images WHERE product_id=?
    ");
    $imgStmt->execute([$product['id']]);
    $product['images'] = $imgStmt->fetchAll(PDO::FETCH_COLUMN);
}
unset($product);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= htmlspecialchars($category['name']) ?></title>

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/fontawesome.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- HEADER -->
<div class="header-bar px-4 py-3 d-flex justify-content-between align-items-center">
  <h3 class="logo">FashionStore</h3>

  <input class="form-control w-50" id="searchInput" placeholder="Search products...">

  <div class="d-flex align-items-center gap-3">
    
    <!-- Login -->
 
<div class="dropdown">

  <a href="#"
     class="icon-btn dropdown-toggle"
     id="userDropdown"
     data-bs-toggle="dropdown"
     aria-expanded="false"
     title="Account">

    <i class="fas fa-user"></i>
  </a>

  <ul class="dropdown-menu dropdown-menu-end shadow"
      aria-labelledby="userDropdown"
      style="min-width:200px">

    <?php if(isset($_SESSION['user_id'])): ?>

      <!-- USER INFO -->
      <li class="px-3 py-2 border-bottom">
        <strong><?= $_SESSION['role'] == 'vendor' ? 'Vendor Account' : 'My Account' ?></strong>
      </li>

      <li>
        <a class="dropdown-item" href="profile.php">
          <i class="fas fa-user-circle me-2"></i> Profile
        </a>
      </li>

      <?php if($_SESSION['role'] == 'vendor'): ?>
      <li>
        <a class="dropdown-item" href="vendor/vendor_index.php">
          <i class="fas fa-store me-2"></i> Vendor Dashboard
        </a>
      </li>
      <?php endif; ?>

      <li><hr class="dropdown-divider"></li>

      <li>
        <a class="dropdown-item text-danger" href="logout.php">
          <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
      </li>

    <?php else: ?>

      <li>
        <a class="dropdown-item" href="login.php">
          <i class="fas fa-sign-in-alt me-2"></i> Login
        </a>
      </li>

      <li>
        <a class="dropdown-item" href="login.php#register">
          <i class="fas fa-user-plus me-2"></i> Register
        </a>
      </li>

    <?php endif; ?>

  </ul>
  
</div>

          <li><a href="index.php" class="cart-btn"><i class="fa fa-home"></i></a></li>

          <button class="btn cat-toggle d-lg-none cart-btn" onclick="toggleCategories()">
  <i class="fas fa-bars"></i>
</button>
    <!-- Cart -->
     <a href="cart.php">
    <button class="cart-btn">
      <i class="fas fa-cart-shopping"></i>
<span class="cart-count"><?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?></span>
    </button>
</a>
  </div>
</div>
<div class="container-fluid mt-4">
<div class="row">
<!-- CATEGORIES -->
<div class="col-lg-3   ">
   <div class="categories-box" id="mobileCategories">
    <div class="categories-header  ">
      Categories
      <span onclick="toggleCategories()">✕</span>
    </div>
    <div class="categories-list">
      <?php foreach($cats as $c): ?>
        <a href="category.php?slug=<?= $c['slug'] ?>">
          <?= htmlspecialchars($c['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

 
<!-- HERO CATEGORY -->
<div class="col-lg-9">
  <div class="category-hero position-relative overflow-hidden">

    <img src="admin/<?= htmlspecialchars($category['image']) ?>"
         class="w-100 h-100 object-fit-cover"
         onerror="this.src='images/no-image.png'">

    <div class="hero-overlay d-flex flex-column justify-content-center align-items-center text-center">
      <h1 class="fw-bold text-white">
        <?= htmlspecialchars($category['name']) ?>
      </h1>

      <p class="text-white-50 mt-2">
        Discover the best products in <?= htmlspecialchars($category['name']) ?>
      </p>
    </div>

  </div>
</div>
</div>
</div>

<!-- PRODUCTS -->
<div class="container mt-5">
<h4 class="mb-4 fw-bold">Latest Products</h4>
<div class="row">

<?php foreach($products as $p):
$img = 'admin/'.$p['main_image'];
?>
<div class="col-lg-3 col-md-6 mb-4 product-item"
     data-name="<?= strtolower($p['name']) ?>">

<div class="product-card" data-aos="fade-up">
    <div class="product-img">
      <img src="<?= $img ?>">
      <div class="product-overlay">
        <button class="view-btn" data-bs-toggle="modal" data-bs-target="#productModal<?= $p['id'] ?>">
          <i class="fas fa-eye"></i>
        </button>
      </div>
    </div>

<div class="product-body"> <h6><?= htmlspecialchars($p['name']) ?></h6>
 <div class="d-flex justify-content-between small text-muted">
   <span><?= $p['category_name'] ?></span> <span><?= $p['brand_name'] ?></span>
   </div> <div class="price"><?= number_format($p['base_price']) ?> EGP</div> 
   <small class="text-success">Stock: <?= $p['stock'] ?></small>

<div class="qty-control mt-2" data-max="<?= $p['stock'] ?>">
  <button type="button" onclick="changeQty(this,-1)">-</button>
  <input type="number" class="qty-input" value="1" min="1" max="<?= $p['stock'] ?>" readonly>
  <button type="button" onclick="changeQty(this,1)">+</button>
</div>

<form method="post" class="d-inline-block w-100">
  <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
  <input type="hidden" name="qty" class="qty-hidden" value="1">
  <button type="submit" name="add_to_cart" class="btn add-cart w-100 mt-2">
    <i class="fas fa-cart-plus"></i> Add to Cart
  </button>
</form>


 </div>
 </div>
</div>

 <!-- MODAL --> 
  <div class="modal fade" id="productModal<?= $p['id'] ?>">
   <div class="modal-dialog modal-lg modal-dialog-centered">
     <div class="modal-content p-3"> <div class="row"> 
      <div class="col-md-6">
         <img id="mainImg<?= $p['id'] ?>" src="<?= $img ?>" class="img-fluid rounded mb-2">
          <div class="d-flex gap-2"> <?php foreach($p['images'] as $im): ?> 
            <img src="admin/<?= $im ?>" class="img-thumbnail"
             style="width:60px;height:60px;cursor:pointer" 
             onclick="document.getElementById('mainImg<?= $p['id'] ?>').src=this.src">
              <?php endforeach; ?> </div> </div> <div class="col-md-6">
                 <h4><?= htmlspecialchars($p['name']) ?></h4> <p><strong>Category:</strong> 
                 <?= htmlspecialchars($p['category_name']) ?></p> <p><strong>Brand:</strong>
                  <?= htmlspecialchars($p['brand_name']) ?></p>
                   <p><strong>Price:</strong> <?= number_format($p['base_price']) ?>
                    EGP</p> <p><strong>Stock:</strong> <?= $p['stock'] ?></p>
                       <p><strong>Available:</strong> <?= $p['stock'] ?></p>
                       <div class="desc-box"><?= nl2br($p['description']) ?></div>
                     <div class="qty-control mt-2" data-max="<?= $p['stock'] ?>">
  <button type="button" onclick="changeQty(this,-1)">-</button>
  <input type="number" class="qty-input" value="1" min="1" max="<?= $p['stock'] ?>" readonly>
  <button type="button" onclick="changeQty(this,1)">+</button>
</div>

<form method="post" class="d-inline-block w-100">
  <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
  <input type="hidden" name="qty" class="qty-hidden" value="1">
  <button type="submit" name="add_to_cart" class="btn add-cart w-100 mt-2">
    <i class="fas fa-cart-plus"></i> Add to Cart
  </button>
</form>
                           </div> </div> </div> </div>
</div>
<?php endforeach; ?>

</div>
</div>
<!-- FOOTER -->
<footer class="footer   text-white mt-5 pt-5 pb-3">
  <div class="container">
    <div class="row">

      <!-- About -->
      <div class="col-md-4 mb-4">
        <h5 class="footer-logo">FashionStore</h5>
        <p>Your one-stop shop for the latest fashion trends. Quality products at best prices!</p>
        <small>&copy; <?= date('Y') ?> FashionStore. All Rights Reserved.</small>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4 mb-4">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="index.php" class="footer-link">Home</a></li>
          <li><a href="categories.php" class="footer-link">Categories</a></li>
          <li><a href="brands.php" class="footer-link">Brands</a></li>
          <li><a href="contact.php" class="footer-link">Contact</a></li>
        </ul>
      </div>

      <!-- Social -->
      <div class="col-md-4 mb-4">
        <h5>Follow Us</h5>
        <div class="social-icons">
          <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

    </div>
  </div>
</footer>



<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/swiper-bundle.min.js"></script>
<script src="js/aos.js"></script>
<script src="js/main.js"></script>
<script src="js/sweetalert2.all.min.js"></script>
 
<?php if(isset($_SESSION['cart_msg'])): ?>
<script>
Swal.fire({
  icon: 'success',
  title: '<?= $_SESSION['cart_msg'] ?>',
  showConfirmButton: false,
  timer: 1500
});
</script>
<?php unset($_SESSION['cart_msg']); endif; ?>

</body>
</html>
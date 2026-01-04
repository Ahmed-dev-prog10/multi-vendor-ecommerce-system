<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Fashion Store</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/fontawesome.min.css">

<style>
body{
    background: linear-gradient(135deg,#162660,#d0e6fd);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family: 'Segoe UI', sans-serif;
}
.auth-card{
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    max-width:900px;
    width:100%;
}
.auth-left{
    background:url("img/fashion-login.jpg") center/cover no-repeat;
}
.nav-pills .nav-link.active{
    background:#162660;
}
.role-box{
    border:1px solid #f1ead1;
    padding:10px;
    border-radius:8px;
    cursor:pointer;
}
.role-box input{
    display:none;
}
.role-box.active{
    border-color:#162660;
    background:#f8f8f8;
}
</style>
</head>

<body>

<div class="auth-card row shadow-lg">
    
    <!-- Left Image -->
    <div class="col-md-6 auth-left d-none d-md-block"></div>

    <!-- Right Form -->
    <div class="col-md-6 p-4">

        <ul class="nav nav-pills mb-4" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#login">Login</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#register">Register</button>
            </li>
        </ul>

        <div class="tab-content">

            <!-- LOGIN -->
            <div class="tab-pane fade show active" id="login">
                <h4 class="mb-3">Welcome Back 👋</h4>

                <form action="login_process.php" method="POST">
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button class="btn btn-dark w-100">Login</button>
                </form>
            </div>

            <!-- REGISTER -->
            <div class="tab-pane fade" id="register">
                <h4 class="mb-3">Create Account ✨</h4>

                <form action="register_process.php" method="POST">

                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <!-- ROLE -->
                    <div class="mb-3">
                        <label class="mb-2 d-block">Account Type</label>
                        <div class="row g-2">

                            <div class="col-6">
                                <label class="role-box active">
                                    <input type="radio" name="role" value="buyer" checked>
                                    <i class="fa fa-shopping-bag"></i> Buyer
                                </label>
                            </div>

                            <div class="col-6">
                                <label class="role-box">
                                    <input type="radio" name="role" value="vendor">
                                    <i class="fa fa-store"></i> Vendor
                                </label>
                            </div>

                        </div>
                    </div>

                    <button class="btn btn-dark w-100">Register</button>
                </form>
            </div>

        </div>

    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.role-box').forEach(box=>{
    box.addEventListener('click',()=>{
        document.querySelectorAll('.role-box').forEach(b=>b.classList.remove('active'));
        box.classList.add('active');
    })
})
</script>

</body>
</html>

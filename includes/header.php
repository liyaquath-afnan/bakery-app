<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;

if ($user) {
    $home = ($user['role'] === 'admin') 
        ? "../admin/dashboard.php" 
        : "../user/home.php";
} else {
    $home = "../index.php";
}
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="navbar">
    <a href="<?php echo $home; ?>" class="logo">🍰 Hibaa Cookss</a>

    <div class="nav-links">
        <a href="<?php echo $home; ?>">Home</a>

        <?php if($user){ ?>
            <?php if($user['role'] === 'admin'){ ?>
                <a href="../admin/add_product.php">Add Product</a>
            <?php } else { ?>
                <a href="../user/cart.php">Cart</a>
                <a href="../user/my_orders.php">Orders</a>
            <?php } ?>
            <a href="../auth/logout.php">Logout</a>
        <?php } else { ?>
            <a href="../auth/login.php">Login</a>
            <a href="../auth/register.php">Register</a>
        <?php } ?>
    </div>
</div>
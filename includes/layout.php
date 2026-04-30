<?php
require_once __DIR__ . '/auth.php';

function renderHeader(string $title = 'Brownie Shop'): void {
    $user = currentUser();
    $cartCount = 0;
    if ($user && $user['role'] === 'buyer') {
        startSession();
        $cartCount = array_sum($_SESSION['cart'] ?? []);
    }
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> – The Brownie Bar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a class="brand" href="/index.php">🍫 The Brownie Bar</a>
    <div class="nav-links">
        <?php if ($user): ?>
            <span class="nav-user">Hi, <?= e($user['name']) ?> <span class="badge"><?= ucfirst($user['role']) ?></span></span>
            <?php if ($user['role'] === 'seller'): ?>
                <a href="/seller/dashboard.php">Dashboard</a>
                <a href="/seller/brownies.php">My Brownies</a>
                <a href="/seller/orders.php">Orders</a>
            <?php else: ?>
                <a href="/buyer/shop.php">Shop</a>
                <a href="/buyer/cart.php">🛒 Cart <?= $cartCount > 0 ? "<span class='cart-count'>{$cartCount}</span>" : '' ?></a>
                <a href="/buyer/orders.php">My Orders</a>
            <?php endif; ?>
            <a href="/logout.php" class="btn-logout">Logout</a>
        <?php else: ?>
            <a href="/index.php">Login</a>
            <a href="/register.php" class="btn-primary">Register</a>
        <?php endif; ?>
    </div>
</nav>
<main class="container">
<?php
}

function renderFooter(): void {
    ?>
</main>
<footer class="footer">
    <p>🍫 The Brownie Bar &copy; <?= date('Y') ?> — Baked with love</p>
</footer>
</body>
</html>
<?php
}

function alertBox(string $type, string $msg): void {
    if ($msg) {
        echo "<div class='alert alert-{$type}'>" . e($msg) . "</div>";
    }
}

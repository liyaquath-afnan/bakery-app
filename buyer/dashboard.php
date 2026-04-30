<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
requireLogin('buyer');

$pdo  = getDB();
$user = currentUser();
$bid  = $user['id'];

startSession();
$cartCount = array_sum($_SESSION['cart'] ?? []);

$totalOrders = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE buyer_id = ?');
$totalOrders->execute([$bid]);
$orderCount = $totalOrders->fetchColumn();

$totalSpent = $pdo->prepare('SELECT COALESCE(SUM(total_price),0) FROM orders WHERE buyer_id = ? AND status != "cancelled"');
$totalSpent->execute([$bid]);
$spent = $totalSpent->fetchColumn();

$recent = $pdo->prepare('SELECT * FROM orders WHERE buyer_id = ? ORDER BY created_at DESC LIMIT 5');
$recent->execute([$bid]);
$orders = $recent->fetchAll();

renderHeader('Buyer Dashboard');
?>

<h1 class="page-title">Welcome, <span><?= e($user['name']) ?></span> 👋</h1>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-num"><?= $orderCount ?></div>
        <div class="stat-label">Orders Placed</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">$<?= number_format($spent, 2) ?></div>
        <div class="stat-label">Total Spent</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= $cartCount ?></div>
        <div class="stat-label">Items in Cart</div>
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--brown-700);">Recent Orders</h2>
        <a href="/buyer/orders.php" class="btn btn-outline btn-sm">All Orders</a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info">No orders yet. <a href="/buyer/shop.php" style="color:var(--caramel);font-weight:600;">Start shopping →</a></div>
    <?php else: ?>
        <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= $o['id'] ?></td>
                    <td>$<?= number_format($o['total_price'], 2) ?></td>
                    <td><span class="status status-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
                    <td><?= date('M j, Y', strtotime($o['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</div>

<div style="margin-top:1.5rem;">
    <a href="/buyer/shop.php" class="btn btn-caramel">Browse Brownies 🍫</a>
    &nbsp;
    <a href="/buyer/cart.php" class="btn btn-primary">View Cart 🛒</a>
</div>

<?php renderFooter(); ?>

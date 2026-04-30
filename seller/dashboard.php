<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
requireLogin('seller');

$pdo  = getDB();
$user = currentUser();
$sid  = $user['id'];

// Stats
$totalBrownies = $pdo->prepare('SELECT COUNT(*) FROM brownies WHERE seller_id = ?');
$totalBrownies->execute([$sid]);
$brownieCount = $totalBrownies->fetchColumn();

$totalOrders = $pdo->prepare('
    SELECT COUNT(DISTINCT o.id)
    FROM orders o
    JOIN order_items oi ON oi.order_id = o.id
    JOIN brownies b ON b.id = oi.brownie_id
    WHERE b.seller_id = ?
');
$totalOrders->execute([$sid]);
$orderCount = $totalOrders->fetchColumn();

$revenue = $pdo->prepare('
    SELECT COALESCE(SUM(oi.quantity * oi.unit_price), 0)
    FROM order_items oi
    JOIN brownies b ON b.id = oi.brownie_id
    JOIN orders o ON o.id = oi.order_id
    WHERE b.seller_id = ? AND o.status != "cancelled"
');
$revenue->execute([$sid]);
$totalRevenue = $revenue->fetchColumn();

// Recent orders
$recentOrders = $pdo->prepare('
    SELECT o.id, o.status, o.created_at, u.name AS buyer_name,
           SUM(oi.quantity * oi.unit_price) AS subtotal
    FROM orders o
    JOIN order_items oi ON oi.order_id = o.id
    JOIN brownies b ON b.id = oi.brownie_id
    JOIN users u ON u.id = o.buyer_id
    WHERE b.seller_id = ?
    GROUP BY o.id, o.status, o.created_at, u.name
    ORDER BY o.created_at DESC
    LIMIT 5
');
$recentOrders->execute([$sid]);
$orders = $recentOrders->fetchAll();

renderHeader('Seller Dashboard');
?>

<h1 class="page-title">Dashboard <span>🍫</span></h1>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-num"><?= $brownieCount ?></div>
        <div class="stat-label">Brownie Listings</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= $orderCount ?></div>
        <div class="stat-label">Total Orders</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">$<?= number_format($totalRevenue, 2) ?></div>
        <div class="stat-label">Revenue Earned</div>
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--brown-700);">Recent Orders</h2>
        <a href="/seller/orders.php" class="btn btn-outline btn-sm">View All</a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info">No orders yet. Once buyers purchase your brownies they'll appear here.</div>
    <?php else: ?>
        <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Buyer</th><th>Subtotal</th><th>Status</th><th>Date</th></tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= $o['id'] ?></td>
                    <td><?= e($o['buyer_name']) ?></td>
                    <td>$<?= number_format($o['subtotal'], 2) ?></td>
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
    <a href="/seller/brownies.php" class="btn btn-primary">Manage My Brownies</a>
    &nbsp;
    <a href="/seller/brownie_form.php" class="btn btn-caramel">+ Add New Brownie</a>
</div>

<?php renderFooter(); ?>

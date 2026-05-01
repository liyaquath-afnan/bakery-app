<?php

require_once __DIR__ . '/../config/db.php';

require_role('user');

$userId = (int) current_user()['id'];
$stmt = $conn->prepare(
    "SELECT o.id, o.total, o.status, o.created_at,
            GROUP_CONCAT(CONCAT(oi.product_name, ' x ', oi.quantity) ORDER BY oi.id SEPARATOR ', ') AS items
     FROM orders o
     LEFT JOIN order_items oi ON oi.order_id = o.id
     WHERE o.user_id = ?
     GROUP BY o.id, o.total, o.status, o.created_at
     ORDER BY o.created_at DESC"
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$orders = $stmt->get_result();

$pageTitle = 'My Orders';
include __DIR__ . '/../includes/header.php';
?>

<section class="section-heading">
    <span class="eyebrow">Order history</span>
    <h1>My Orders</h1>
    <p>Track your submitted bakery orders and their current status.</p>
</section>

<?php if ($orders->num_rows === 0) { ?>
    <section class="empty-state">
        <h2>No orders yet</h2>
        <p>Your completed checkouts will appear here.</p>
        <a href="<?php echo e(app_url('user/home.php')); ?>" class="btn">Browse Products</a>
    </section>
<?php } else { ?>
    <section class="order-list">
        <?php while ($order = $orders->fetch_assoc()) { ?>
            <article class="order-card">
                <div>
                    <span class="status-pill status-<?php echo e($order['status']); ?>"><?php echo e(ucfirst($order['status'])); ?></span>
                    <h2>Order #<?php echo e($order['id']); ?></h2>
                    <p><?php echo e($order['items'] ?: 'No items'); ?></p>
                </div>
                <div class="order-meta">
                    <strong><?php echo e(format_money($order['total'])); ?></strong>
                    <span><?php echo e(date('M j, Y g:i A', strtotime($order['created_at']))); ?></span>
                </div>
            </article>
        <?php } ?>
    </section>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

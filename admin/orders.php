<?php

require_once __DIR__ . '/../config/db.php';

require_role('admin');

$statuses = ['pending', 'preparing', 'completed', 'cancelled'];

if (is_post()) {
    require_valid_csrf('admin/orders.php');

    $orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';

    if ($orderId && in_array($status, $statuses, true)) {
        $stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->bind_param('si', $status, $orderId);
        $stmt->execute();
        flash('success', 'Order status updated.');
    } else {
        flash('error', 'Could not update that order.');
    }

    redirect_to('admin/orders.php');
}

$orders = $conn->query(
    "SELECT o.id, o.total, o.status, o.created_at, u.name AS customer_name, u.email AS customer_email,
            GROUP_CONCAT(CONCAT(oi.product_name, ' x ', oi.quantity) ORDER BY oi.id SEPARATOR ', ') AS items
     FROM orders o
     INNER JOIN users u ON u.id = o.user_id
     LEFT JOIN order_items oi ON oi.order_id = o.id
     GROUP BY o.id, o.total, o.status, o.created_at, u.name, u.email
     ORDER BY o.created_at DESC"
);

$pageTitle = 'Orders';
include __DIR__ . '/../includes/header.php';
?>

<section class="section-heading">
    <span class="eyebrow">Admin</span>
    <h1>Orders</h1>
    <p>Review customer orders and update their fulfillment status.</p>
</section>

<?php if ($orders->num_rows === 0) { ?>
    <section class="empty-state">
        <h2>No orders yet</h2>
        <p>New customer orders will appear here after checkout.</p>
    </section>
<?php } else { ?>
    <section class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch_assoc()) { ?>
                    <tr>
                        <td>#<?php echo e($order['id']); ?></td>
                        <td>
                            <strong><?php echo e($order['customer_name']); ?></strong>
                            <span><?php echo e($order['customer_email']); ?></span>
                        </td>
                        <td><?php echo e($order['items'] ?: 'No items'); ?></td>
                        <td><?php echo e(format_money($order['total'])); ?></td>
                        <td>
                            <form method="POST" class="inline-form">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="order_id" value="<?php echo e($order['id']); ?>">
                                <select name="status" aria-label="Order status">
                                    <?php foreach ($statuses as $status) { ?>
                                        <option value="<?php echo e($status); ?>" <?php echo $order['status'] === $status ? 'selected' : ''; ?>>
                                            <?php echo e(ucfirst($status)); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <button type="submit" class="btn btn-small">Save</button>
                            </form>
                        </td>
                        <td><?php echo e(date('M j, Y g:i A', strtotime($order['created_at']))); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

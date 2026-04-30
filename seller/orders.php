<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
requireLogin('seller');

$pdo  = getDB();
$user = currentUser();
$sid  = $user['id'];

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $allowed = ['pending', 'confirmed', 'delivered', 'cancelled'];
    $status  = $_POST['status'];
    if (in_array($status, $allowed)) {
        // Only update if this order contains at least one item from this seller
        $check = $pdo->prepare('
            SELECT COUNT(*) FROM order_items oi
            JOIN brownies b ON b.id = oi.brownie_id
            WHERE oi.order_id = ? AND b.seller_id = ?
        ');
        $check->execute([(int)$_POST['order_id'], $sid]);
        if ($check->fetchColumn() > 0) {
            $upd = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
            $upd->execute([$status, (int)$_POST['order_id']]);
            flash('success', 'Order status updated.');
        }
    }
    header('Location: /seller/orders.php');
    exit;
}

// Fetch all orders containing this seller's brownies
$stmt = $pdo->prepare('
    SELECT o.id, o.status, o.created_at,
           u.name AS buyer_name, u.email AS buyer_email,
           SUM(oi.quantity * oi.unit_price) AS subtotal,
           GROUP_CONCAT(b.name, " x", oi.quantity SEPARATOR ", ") AS items_summary
    FROM orders o
    JOIN order_items oi ON oi.order_id = o.id
    JOIN brownies b ON b.id = oi.brownie_id
    JOIN users u ON u.id = o.buyer_id
    WHERE b.seller_id = ?
    GROUP BY o.id, o.status, o.created_at, u.name, u.email
    ORDER BY o.created_at DESC
');
$stmt->execute([$sid]);
$orders = $stmt->fetchAll();

renderHeader('Manage Orders');
?>

<h1 class="page-title">Customer <span>Orders</span></h1>

<?php alertBox('success', flash('success')); ?>

<?php if (empty($orders)): ?>
    <div class="alert alert-info">No orders yet. When buyers purchase your brownies, orders will appear here.</div>
<?php else: ?>
<div class="card">
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>#</th><th>Buyer</th><th>Items</th><th>Subtotal</th><th>Status</th><th>Date</th><th>Update</th></tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><strong>#<?= $o['id'] ?></strong></td>
                <td><?= e($o['buyer_name']) ?><br><small style="color:var(--muted);"><?= e($o['buyer_email']) ?></small></td>
                <td style="max-width:200px;font-size:.85rem;"><?= e($o['items_summary']) ?></td>
                <td>$<?= number_format($o['subtotal'], 2) ?></td>
                <td><span class="status status-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
                <td><?= date('M j, Y', strtotime($o['created_at'])) ?></td>
                <td>
                    <form method="POST" action="/seller/orders.php" style="display:flex;gap:.4rem;align-items:center;">
                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                        <select name="status" class="form-control" style="width:130px;padding:.35rem .6rem;font-size:.83rem;">
                            <?php foreach (['pending','confirmed','delivered','cancelled'] as $s): ?>
                                <option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php endif; ?>

<?php renderFooter(); ?>

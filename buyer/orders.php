<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
requireLogin('buyer');

$pdo  = getDB();
$user = currentUser();
$bid  = $user['id'];

// Cancel order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $cancelId = (int)$_POST['cancel_id'];
    // Only allow cancelling pending orders belonging to this buyer
    $check = $pdo->prepare("SELECT id FROM orders WHERE id = ? AND buyer_id = ? AND status = 'pending'");
    $check->execute([$cancelId, $bid]);
    if ($check->fetch()) {
        // Restore stock
        $items = $pdo->prepare('SELECT brownie_id, quantity FROM order_items WHERE order_id = ?');
        $items->execute([$cancelId]);
        foreach ($items->fetchAll() as $item) {
            $pdo->prepare('UPDATE brownies SET stock = stock + ? WHERE id = ?')
                ->execute([$item['quantity'], $item['brownie_id']]);
        }
        $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?")->execute([$cancelId]);
        flash('success', 'Order #' . $cancelId . ' has been cancelled and stock restored.');
    }
    header('Location: /buyer/orders.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE buyer_id = ? ORDER BY created_at DESC');
$stmt->execute([$bid]);
$orders = $stmt->fetchAll();

renderHeader('My Orders');
?>

<h1 class="page-title">My <span>Orders</span></h1>

<?php alertBox('success', flash('success')); ?>
<?php alertBox('danger',  flash('error')); ?>

<?php if (empty($orders)): ?>
    <div class="alert alert-info">You haven't placed any orders yet. <a href="/buyer/shop.php" style="color:var(--caramel);font-weight:600;">Start shopping →</a></div>
<?php else: ?>

<?php foreach ($orders as $o): ?>
    <?php
        $items = $pdo->prepare('
            SELECT oi.quantity, oi.unit_price, b.name
            FROM order_items oi
            JOIN brownies b ON b.id = oi.brownie_id
            WHERE oi.order_id = ?
        ');
        $items->execute([$o['id']]);
        $lineItems = $items->fetchAll();
    ?>
    <div class="card" style="margin-bottom:1.2rem;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:.8rem;margin-bottom:1rem;">
            <div>
                <strong style="font-size:1rem;">Order #<?= $o['id'] ?></strong>
                <div style="font-size:.83rem;color:var(--muted);margin-top:3px;">
                    Placed on <?= date('F j, Y \a\t g:i A', strtotime($o['created_at'])) ?>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:.8rem;">
                <span class="status status-<?= $o['status'] ?>"><?= $o['status'] ?></span>
                <strong style="font-size:1.05rem;color:var(--caramel);">$<?= number_format($o['total_price'], 2) ?></strong>
            </div>
        </div>

        <div style="border-top:1px solid #EEE6DD;padding-top:.9rem;">
            <?php foreach ($lineItems as $li): ?>
                <div style="display:flex;justify-content:space-between;font-size:.9rem;margin-bottom:.4rem;">
                    <span><?= e($li['name']) ?> × <?= $li['quantity'] ?></span>
                    <span>$<?= number_format($li['unit_price'] * $li['quantity'], 2) ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($o['status'] === 'pending'): ?>
            <div style="margin-top:1rem;">
                <form method="POST" action="/buyer/orders.php"
                      onsubmit="return confirm('Are you sure you want to cancel this order?')">
                    <input type="hidden" name="cancel_id" value="<?= $o['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Cancel Order</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<?php endif; ?>

<?php renderFooter(); ?>

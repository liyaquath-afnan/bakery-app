<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
requireLogin('seller');

$pdo  = getDB();
$user = currentUser();
$sid  = $user['id'];

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $del = $pdo->prepare('DELETE FROM brownies WHERE id = ? AND seller_id = ?');
    $del->execute([(int)$_POST['delete_id'], $sid]);
    flash('success', 'Brownie deleted.');
    header('Location: /seller/brownies.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM brownies WHERE seller_id = ? ORDER BY created_at DESC');
$stmt->execute([$sid]);
$brownies = $stmt->fetchAll();

renderHeader('My Brownies');
?>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.8rem;">
    <h1 class="page-title" style="margin:0;">My <span>Brownies</span></h1>
    <a href="/seller/brownie_form.php" class="btn btn-caramel">+ Add New Brownie</a>
</div>

<?php alertBox('success', flash('success')); ?>
<?php alertBox('danger',  flash('error')); ?>

<?php if (empty($brownies)): ?>
    <div class="alert alert-info">You haven't listed any brownies yet. <a href="/seller/brownie_form.php" style="color:var(--caramel);font-weight:600;">Add your first one →</a></div>
<?php else: ?>
<div class="card">
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>Name</th><th>Price</th><th>Stock</th><th>Listed On</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($brownies as $b): ?>
            <?php
                $stockClass = $b['stock'] === 0 ? 'out' : ($b['stock'] <= 5 ? 'low' : '');
            ?>
            <tr>
                <td>
                    <strong><?= e($b['name']) ?></strong>
                    <?php if ($b['description']): ?>
                        <div style="font-size:.8rem;color:var(--muted);margin-top:2px;"><?= e(substr($b['description'], 0, 60)) ?>…</div>
                    <?php endif; ?>
                </td>
                <td>$<?= number_format($b['price'], 2) ?></td>
                <td><span class="stock-badge <?= $stockClass ?>"><?= $b['stock'] ?> left</span></td>
                <td><?= date('M j, Y', strtotime($b['created_at'])) ?></td>
                <td>
                    <div class="actions">
                        <a href="/seller/brownie_form.php?id=<?= $b['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="/seller/brownies.php"
                              onsubmit="return confirm('Delete <?= e($b['name']) ?>?')">
                            <input type="hidden" name="delete_id" value="<?= $b['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php endif; ?>

<?php renderFooter(); ?>

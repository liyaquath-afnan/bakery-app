<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
requireLogin('buyer');

startSession();
$pdo = getDB();

// Add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['brownie_id'])) {
    $bid = (int)$_POST['brownie_id'];
    $qty = max(1, (int)($_POST['qty'] ?? 1));

    // Validate brownie exists and has stock
    $check = $pdo->prepare('SELECT stock FROM brownies WHERE id = ?');
    $check->execute([$bid]);
    $b = $check->fetch();

    if ($b && $b['stock'] >= $qty) {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $_SESSION['cart'][$bid] = ($_SESSION['cart'][$bid] ?? 0) + $qty;
        flash('success', 'Added to cart!');
    } else {
        flash('error', 'Not enough stock available.');
    }
    header('Location: /buyer/shop.php');
    exit;
}

$stmt = $pdo->query('SELECT b.*, u.name AS seller_name FROM brownies b JOIN users u ON u.id = b.seller_id WHERE b.stock > 0 ORDER BY b.created_at DESC');
$brownies = $stmt->fetchAll();

renderHeader('Browse Brownies');
?>

<h1 class="page-title">Shop <span>Brownies</span></h1>

<?php alertBox('success', flash('success')); ?>
<?php alertBox('danger',  flash('error')); ?>

<?php if (empty($brownies)): ?>
    <div class="alert alert-info">No brownies are available right now. Check back soon!</div>
<?php else: ?>
<div class="card-grid">
<?php foreach ($brownies as $b): ?>
    <div class="brownie-card">
        <div class="brownie-thumb">🍫</div>
        <div class="brownie-body">
            <div class="brownie-name"><?= e($b['name']) ?></div>
            <div class="brownie-desc"><?= e($b['description']) ?></div>
            <div style="font-size:.78rem;color:var(--muted);margin-top:.3rem;">By <?= e($b['seller_name']) ?></div>
            <div class="brownie-meta">
                <span class="price">$<?= number_format($b['price'], 2) ?></span>
                <span class="stock-badge <?= $b['stock'] <= 5 ? 'low' : '' ?>"><?= $b['stock'] ?> left</span>
            </div>
            <form method="POST" action="/buyer/shop.php" style="margin-top:.8rem;display:flex;gap:.5rem;align-items:center;">
                <input type="hidden" name="brownie_id" value="<?= $b['id'] ?>">
                <input type="number" name="qty" value="1" min="1" max="<?= $b['stock'] ?>" class="qty-input">
                <button type="submit" class="btn btn-caramel btn-sm" style="flex:1;">Add to Cart</button>
            </form>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php endif; ?>

<?php renderFooter(); ?>

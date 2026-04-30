<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
requireLogin('buyer');

startSession();
$pdo  = getDB();
$user = currentUser();
$bid  = $user['id'];

// Remove item from cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_id'])) {
    unset($_SESSION['cart'][(int)$_POST['remove_id']]);
    flash('success', 'Item removed from cart.');
    header('Location: /buyer/cart.php');
    exit;
}

// Update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] ?? [] as $id => $qty) {
        $qty = max(0, (int)$qty);
        if ($qty === 0) {
            unset($_SESSION['cart'][(int)$id]);
        } else {
            $_SESSION['cart'][(int)$id] = $qty;
        }
    }
    flash('success', 'Cart updated.');
    header('Location: /buyer/cart.php');
    exit;
}

// Checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) {
        flash('error', 'Your cart is empty.');
        header('Location: /buyer/cart.php');
        exit;
    }

    // Verify stock and calculate total
    $total = 0;
    $lineItems = [];
    $stockOk = true;

    foreach ($cart as $brownieId => $qty) {
        $stmt = $pdo->prepare('SELECT * FROM brownies WHERE id = ?');
        $stmt->execute([$brownieId]);
        $b = $stmt->fetch();
        if (!$b || $b['stock'] < $qty) {
            flash('error', 'Some items are out of stock. Please review your cart.');
            $stockOk = false;
            break;
        }
        $total += $b['price'] * $qty;
        $lineItems[] = ['brownie' => $b, 'qty' => $qty];
    }

    if ($stockOk) {
        // Create order
        $pdo->beginTransaction();
        try {
            $orderStmt = $pdo->prepare('INSERT INTO orders (buyer_id, total_price) VALUES (?, ?)');
            $orderStmt->execute([$bid, $total]);
            $orderId = $pdo->lastInsertId();

            foreach ($lineItems as $li) {
                $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, brownie_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
                $itemStmt->execute([$orderId, $li['brownie']['id'], $li['qty'], $li['brownie']['price']]);

                // Decrement stock
                $stockStmt = $pdo->prepare('UPDATE brownies SET stock = stock - ? WHERE id = ?');
                $stockStmt->execute([$li['qty'], $li['brownie']['id']]);
            }

            $pdo->commit();
            $_SESSION['cart'] = [];
            flash('success', 'Order #' . $orderId . ' placed successfully! 🎉');
            header('Location: /buyer/orders.php');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            flash('error', 'Checkout failed. Please try again.');
        }
    }
    header('Location: /buyer/cart.php');
    exit;
}

// Build cart display
$cart = $_SESSION['cart'] ?? [];
$cartItems = [];
$total = 0;

foreach ($cart as $brownieId => $qty) {
    $stmt = $pdo->prepare('SELECT * FROM brownies WHERE id = ?');
    $stmt->execute([$brownieId]);
    $b = $stmt->fetch();
    if ($b) {
        $subtotal    = $b['price'] * $qty;
        $total      += $subtotal;
        $cartItems[] = ['brownie' => $b, 'qty' => $qty, 'subtotal' => $subtotal];
    }
}

renderHeader('Your Cart');
?>

<h1 class="page-title">Your <span>Cart</span> 🛒</h1>

<?php alertBox('success', flash('success')); ?>
<?php alertBox('danger',  flash('error')); ?>

<?php if (empty($cartItems)): ?>
    <div class="alert alert-info">Your cart is empty. <a href="/buyer/shop.php" style="color:var(--caramel);font-weight:600;">Browse brownies →</a></div>
<?php else: ?>

<div class="cart-layout">
    <!-- Cart Items -->
    <div>
        <form method="POST" action="/buyer/cart.php">
        <div class="card">
            <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Brownie</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td>
                            <strong><?= e($item['brownie']['name']) ?></strong>
                            <div style="font-size:.78rem;color:var(--muted);"><?= $item['brownie']['stock'] ?> in stock</div>
                        </td>
                        <td>$<?= number_format($item['brownie']['price'], 2) ?></td>
                        <td>
                            <input type="number" name="quantities[<?= $item['brownie']['id'] ?>]"
                                   value="<?= $item['qty'] ?>" min="0" max="<?= $item['brownie']['stock'] ?>"
                                   class="qty-input">
                        </td>
                        <td><strong>$<?= number_format($item['subtotal'], 2) ?></strong></td>
                        <td>
                            <form method="POST" action="/buyer/cart.php">
                                <input type="hidden" name="remove_id" value="<?= $item['brownie']['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">✕</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
        <button type="submit" name="update_cart" value="1" class="btn btn-outline btn-sm">Update Cart</button>
        </form>
    </div>

    <!-- Order Summary -->
    <div class="order-summary">
        <h3>Order Summary</h3>
        <?php foreach ($cartItems as $item): ?>
            <div class="summary-row">
                <span><?= e($item['brownie']['name']) ?> × <?= $item['qty'] ?></span>
                <span>$<?= number_format($item['subtotal'], 2) ?></span>
            </div>
        <?php endforeach; ?>
        <div class="summary-row summary-total">
            <span>Total</span>
            <span>$<?= number_format($total, 2) ?></span>
        </div>
        <form method="POST" action="/buyer/cart.php" style="margin-top:1.2rem;">
            <button type="submit" name="checkout" value="1" class="btn btn-caramel btn-full">
                Place Order 🍫
            </button>
        </form>
        <a href="/buyer/shop.php" class="btn btn-outline btn-full" style="margin-top:.7rem;">Continue Shopping</a>
    </div>
</div>

<?php endif; ?>

<?php renderFooter(); ?>

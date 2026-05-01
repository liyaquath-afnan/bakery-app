<?php

require_once __DIR__ . '/../config/db.php';

require_role('user');

if (is_post()) {
    require_valid_csrf('user/cart.php');

    $cart = sanitize_cart();

    if (isset($_POST['remove_id'])) {
        $productId = filter_input(INPUT_POST, 'remove_id', FILTER_VALIDATE_INT);
        if ($productId && isset($cart[$productId])) {
            unset($cart[$productId]);
            $_SESSION['cart'] = $cart;
            flash('success', 'Item removed from cart.');
        }
        redirect_to('user/cart.php');
    }

    $action = $_POST['action'] ?? 'update';

    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        flash('success', 'Cart cleared.');
        redirect_to('user/cart.php');
    }

    $quantities = $_POST['quantities'] ?? [];

    foreach ($quantities as $productId => $quantity) {
        $productId = (int) $productId;
        $quantity = filter_var($quantity, FILTER_VALIDATE_INT, [
            'options' => [
                'min_range' => 0,
                'max_range' => 99,
            ],
        ]);

        if ($productId <= 0 || $quantity === false) {
            continue;
        }

        if ($quantity === 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $quantity;
        }
    }

    $_SESSION['cart'] = $cart;
    flash('success', 'Cart updated.');
    redirect_to('user/cart.php');
}

$cart = sanitize_cart();
$items = [];
$total = 0;

foreach ($cart as $productId => $quantity) {
    $stmt = $conn->prepare('SELECT id, name, price, image_url FROM products WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) {
        unset($cart[$productId]);
        continue;
    }

    $subtotal = (float) $product['price'] * (int) $quantity;
    $total += $subtotal;
    $items[] = [
        'product' => $product,
        'quantity' => (int) $quantity,
        'subtotal' => $subtotal,
    ];
}

$_SESSION['cart'] = $cart;

$pageTitle = 'Cart';
include __DIR__ . '/../includes/header.php';
?>

<section class="section-heading">
    <span class="eyebrow">Checkout</span>
    <h1>Your Cart</h1>
    <p>Review quantities before placing your bakery order.</p>
</section>

<?php if (!$items) { ?>
    <section class="empty-state">
        <h2>Your cart is empty</h2>
        <p>Add items from the shop to begin an order.</p>
        <a href="<?php echo e(app_url('user/home.php')); ?>" class="btn">Browse Products</a>
    </section>
<?php } else { ?>
    <section class="cart-layout">
        <form method="POST" class="cart-list">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="update">

            <?php foreach ($items as $item) { ?>
                <?php $product = $item['product']; ?>
                <article class="cart-item">
                    <div class="mini-media">
                        <?php if (!empty($product['image_url'])) { ?>
                            <img src="<?php echo e($product['image_url']); ?>" alt="<?php echo e($product['name']); ?>">
                        <?php } else { ?>
                            <span><?php echo e(substr($product['name'], 0, 1)); ?></span>
                        <?php } ?>
                    </div>
                    <div>
                        <h3><?php echo e($product['name']); ?></h3>
                        <p><?php echo e(format_money($product['price'])); ?> each</p>
                    </div>
                    <label class="quantity-field">
                        <span>Qty</span>
                        <input type="number" name="quantities[<?php echo e($product['id']); ?>]" min="0" max="99" value="<?php echo e($item['quantity']); ?>">
                    </label>
                    <strong><?php echo e(format_money($item['subtotal'])); ?></strong>
                    <button type="submit" name="remove_id" value="<?php echo e($product['id']); ?>" class="icon-button" aria-label="Remove <?php echo e($product['name']); ?>">
                        &times;
                    </button>
                </article>
            <?php } ?>

            <div class="form-actions">
                <button type="submit" class="btn btn-secondary">Update Cart</button>
                <button type="submit" name="action" value="clear" class="btn btn-danger" data-confirm="Clear all items from your cart?">Clear Cart</button>
            </div>
        </form>

        <aside class="summary-panel">
            <h2>Order Summary</h2>
            <div class="summary-row">
                <span>Items</span>
                <strong><?php echo e(cart_count()); ?></strong>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <strong><?php echo e(format_money($total)); ?></strong>
            </div>
            <form method="POST" action="<?php echo e(app_url('user/place_order.php')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn full-width">Place Order</button>
            </form>
        </aside>
    </section>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

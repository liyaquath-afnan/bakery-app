<?php

require_once __DIR__ . '/../config/db.php';

require_role('user');

if (is_post()) {
    require_valid_csrf('user/home.php');

    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $quantity = normalize_quantity($_POST['quantity'] ?? 1);

    if ($productId) {
        $stmt = $conn->prepare('SELECT id FROM products WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $productId);
        $stmt->execute();

        if ($stmt->get_result()->fetch_assoc()) {
            $_SESSION['cart'] = $_SESSION['cart'] ?? [];
            $_SESSION['cart'][$productId] = min(99, (int) ($_SESSION['cart'][$productId] ?? 0) + $quantity);
            flash('success', 'Product added to your cart.');
        } else {
            flash('error', 'That product is no longer available.');
        }
    }

    redirect_to('user/home.php');
}

$products = $conn->query('SELECT id, name, price, description, image_url FROM products ORDER BY name ASC');

$pageTitle = 'Shop';
include __DIR__ . '/../includes/header.php';
?>

<section class="shop-hero">
    <div class="section-heading">
        <span class="eyebrow">Customer shop</span>
        <h1>Fresh Bakery Items</h1>
        <p>Choose your favorites and place an order when your cart is ready.</p>
    </div>
    <a href="<?php echo e(app_url('user/cart.php')); ?>" class="btn btn-secondary">View Cart (<?php echo e(cart_count()); ?>)</a>
</section>

<?php if ($products->num_rows === 0) { ?>
    <section class="empty-state">
        <h2>No products available</h2>
        <p>Please check back soon. The bakery menu is being prepared.</p>
    </section>
<?php } else { ?>
    <section class="product-grid">
        <?php while ($product = $products->fetch_assoc()) { ?>
            <article class="product-card">
                <div class="product-media">
                    <?php if (!empty($product['image_url'])) { ?>
                        <img src="<?php echo e($product['image_url']); ?>" alt="<?php echo e($product['name']); ?>">
                    <?php } else { ?>
                        <span><?php echo e(substr($product['name'], 0, 1)); ?></span>
                    <?php } ?>
                </div>
                <div class="product-body">
                    <div>
                        <h3><?php echo e($product['name']); ?></h3>
                        <strong><?php echo e(format_money($product['price'])); ?></strong>
                    </div>
                    <p><?php echo e($product['description']); ?></p>
                </div>
                <form method="POST" class="add-cart-form">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="product_id" value="<?php echo e($product['id']); ?>">
                    <label>
                        <span>Qty</span>
                        <input type="number" name="quantity" min="1" max="99" value="1">
                    </label>
                    <button type="submit" class="btn">Add to Cart</button>
                </form>
            </article>
        <?php } ?>
    </section>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

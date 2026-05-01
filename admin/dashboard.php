<?php

require_once __DIR__ . '/../config/db.php';

require_role('admin');

$productCount = (int) $conn->query('SELECT COUNT(*) AS total FROM products')->fetch_assoc()['total'];
$orderCount = (int) $conn->query('SELECT COUNT(*) AS total FROM orders')->fetch_assoc()['total'];
$revenue = (float) $conn->query("SELECT COALESCE(SUM(total), 0) AS total FROM orders WHERE status <> 'cancelled'")->fetch_assoc()['total'];

$products = $conn->query('SELECT id, name, price, description, image_url FROM products ORDER BY id DESC');

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<section class="section-heading">
    <span class="eyebrow">Admin workspace</span>
    <h1>Product Dashboard</h1>
    <p>Manage the bakery menu and keep customer-facing products up to date.</p>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <span>Products</span>
        <strong><?php echo e($productCount); ?></strong>
    </article>
    <article class="stat-card">
        <span>Orders</span>
        <strong><?php echo e($orderCount); ?></strong>
    </article>
    <article class="stat-card">
        <span>Revenue</span>
        <strong><?php echo e(format_money($revenue)); ?></strong>
    </article>
</section>

<div class="toolbar">
    <h2>Products</h2>
    <a href="<?php echo e(app_url('admin/add_product.php')); ?>" class="btn">Add Product</a>
</div>

<?php if ($products->num_rows === 0) { ?>
    <section class="empty-state">
        <h2>No products yet</h2>
        <p>Add your first bakery item to start taking customer orders.</p>
        <a href="<?php echo e(app_url('admin/add_product.php')); ?>" class="btn">Add Product</a>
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
                <div class="card-actions">
                    <a class="btn btn-secondary" href="<?php echo e(app_url('admin/edit_product.php?id=' . (int) $product['id'])); ?>">Edit</a>
                    <form method="POST" action="<?php echo e(app_url('admin/delete_product.php')); ?>" data-confirm="Delete this product? Existing orders will keep their saved item details.">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="id" value="<?php echo e($product['id']); ?>">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </article>
        <?php } ?>
    </section>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

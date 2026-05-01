<?php

require_once __DIR__ . '/../config/db.php';

require_role('admin');

$errors = [];
$product = [
    'name' => '',
    'price' => '',
    'description' => '',
    'image_url' => '',
];

if (is_post()) {
    require_valid_csrf('admin/add_product.php');

    $product['name'] = trim($_POST['name'] ?? '');
    $product['price'] = trim($_POST['price'] ?? '');
    $product['description'] = trim($_POST['description'] ?? '');
    $product['image_url'] = trim($_POST['image_url'] ?? '');

    if (strlen($product['name']) < 2) {
        $errors[] = 'Product name must be at least 2 characters.';
    }

    if (!is_numeric($product['price']) || (float) $product['price'] <= 0) {
        $errors[] = 'Price must be greater than zero.';
    }

    if (strlen($product['description']) < 5) {
        $errors[] = 'Add a short product description.';
    }

    if ($product['image_url'] !== '' && !filter_var($product['image_url'], FILTER_VALIDATE_URL)) {
        $errors[] = 'Image URL must be a valid URL.';
    }

    if (!$errors) {
        $price = (float) $product['price'];
        $stmt = $conn->prepare('INSERT INTO products (name, price, description, image_url) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('sdss', $product['name'], $price, $product['description'], $product['image_url']);
        $stmt->execute();

        flash('success', 'Product added successfully.');
        redirect_to('admin/dashboard.php');
    }
}

$pageTitle = 'Add Product';
include __DIR__ . '/../includes/header.php';
?>

<section class="form-panel">
    <div class="section-heading">
        <span class="eyebrow">Admin</span>
        <h1>Add Product</h1>
        <p>Create a new item for customers to order.</p>
    </div>

    <?php if ($errors) { ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error) { ?>
                <p><?php echo e($error); ?></p>
            <?php } ?>
        </div>
    <?php } ?>

    <form method="POST" class="form-grid" novalidate>
        <?php echo csrf_field(); ?>

        <label>
            <span>Product Name</span>
            <input type="text" name="name" value="<?php echo e($product['name']); ?>" placeholder="Chocolate Cupcake" required>
        </label>

        <label>
            <span>Price</span>
            <input type="number" name="price" value="<?php echo e($product['price']); ?>" min="0.01" step="0.01" placeholder="120.00" required>
        </label>

        <label class="full-span">
            <span>Description</span>
            <textarea name="description" rows="5" placeholder="Short customer-friendly description" required><?php echo e($product['description']); ?></textarea>
        </label>

        <label class="full-span">
            <span>Image URL</span>
            <input type="url" name="image_url" value="<?php echo e($product['image_url']); ?>" placeholder="https://example.com/product.jpg">
        </label>

        <div class="form-actions full-span">
            <a href="<?php echo e(app_url('admin/dashboard.php')); ?>" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn">Add Product</button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
requireLogin('seller');

$pdo  = getDB();
$user = currentUser();
$sid  = $user['id'];

$editId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$brownie = null;

// Load existing brownie for editing
if ($editId) {
    $stmt = $pdo->prepare('SELECT * FROM brownies WHERE id = ? AND seller_id = ?');
    $stmt->execute([$editId, $sid]);
    $brownie = $stmt->fetch();
    if (!$brownie) {
        flash('error', 'Brownie not found or access denied.');
        header('Location: /seller/brownies.php');
        exit;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $stock       = (int)($_POST['stock'] ?? 0);

    if (!$name || $price <= 0 || $stock < 0) {
        $error = 'Please provide a valid name, price (> 0), and stock (≥ 0).';
    } else {
        if ($editId) {
            // UPDATE
            $stmt = $pdo->prepare('
                UPDATE brownies SET name=?, description=?, price=?, stock=?
                WHERE id=? AND seller_id=?
            ');
            $stmt->execute([$name, $description, $price, $stock, $editId, $sid]);
            flash('success', 'Brownie updated successfully!');
        } else {
            // INSERT
            $stmt = $pdo->prepare('
                INSERT INTO brownies (seller_id, name, description, price, stock)
                VALUES (?, ?, ?, ?, ?)
            ');
            $stmt->execute([$sid, $name, $description, $price, $stock]);
            flash('success', 'New brownie listed successfully!');
        }
        header('Location: /seller/brownies.php');
        exit;
    }
}

$pageTitle = $editId ? 'Edit Brownie' : 'Add New Brownie';
renderHeader($pageTitle);
?>

<div style="max-width:600px;">
    <a href="/seller/brownies.php" style="color:var(--caramel);font-weight:600;font-size:.9rem;">← Back to My Brownies</a>

    <h1 class="page-title" style="margin-top:1rem;"><?= $editId ? 'Edit <span>Brownie</span>' : 'Add <span>New Brownie</span>' ?></h1>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="form-box">
        <form method="POST" action="/seller/brownie_form.php<?= $editId ? '?id='.$editId : '' ?>">
            <div class="form-group">
                <label for="name">Brownie Name *</label>
                <input type="text" id="name" name="name" class="form-control"
                       value="<?= e($_POST['name'] ?? $brownie['name'] ?? '') ?>"
                       placeholder="e.g. Salted Caramel Swirl" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control"
                          rows="4" placeholder="Tell buyers what makes this brownie special…"><?= e($_POST['description'] ?? $brownie['description'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="price">Price per piece (USD) *</label>
                <input type="number" id="price" name="price" class="form-control"
                       step="0.01" min="0.01"
                       value="<?= e($_POST['price'] ?? $brownie['price'] ?? '') ?>"
                       placeholder="3.99" required>
            </div>
            <div class="form-group">
                <label for="stock">Stock Quantity *</label>
                <input type="number" id="stock" name="stock" class="form-control"
                       min="0"
                       value="<?= e($_POST['stock'] ?? $brownie['stock'] ?? 0) ?>"
                       placeholder="50" required>
            </div>

            <div class="actions" style="margin-top:1.5rem;">
                <button type="submit" class="btn btn-caramel"><?= $editId ? 'Save Changes' : 'List Brownie' ?></button>
                <a href="/seller/brownies.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php renderFooter(); ?>

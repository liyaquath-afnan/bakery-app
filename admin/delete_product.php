<?php

require_once __DIR__ . '/../config/db.php';

require_role('admin');

if (!is_post()) {
    redirect_to('admin/dashboard.php');
}

require_valid_csrf('admin/dashboard.php');

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    flash('error', 'Product not found.');
    redirect_to('admin/dashboard.php');
}

$stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();

flash('success', 'Product deleted successfully.');
redirect_to('admin/dashboard.php');

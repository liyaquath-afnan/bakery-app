<?php

require_once __DIR__ . '/../config/db.php';

require_role('user');

if (!is_post()) {
    redirect_to('user/cart.php');
}

require_valid_csrf('user/cart.php');

$cart = sanitize_cart();

if (!$cart) {
    flash('error', 'Your cart is empty.');
    redirect_to('user/cart.php');
}

$items = [];
$total = 0;

foreach ($cart as $productId => $quantity) {
    $stmt = $conn->prepare('SELECT id, name, price FROM products WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) {
        continue;
    }

    $quantity = (int) $quantity;
    $unitPrice = (float) $product['price'];
    $total += $unitPrice * $quantity;
    $items[] = [
        'product_id' => (int) $product['id'],
        'product_name' => $product['name'],
        'unit_price' => $unitPrice,
        'quantity' => $quantity,
    ];
}

if (!$items) {
    $_SESSION['cart'] = [];
    flash('error', 'The items in your cart are no longer available.');
    redirect_to('user/home.php');
}

try {
    $conn->begin_transaction();

    $userId = (int) current_user()['id'];
    $stmt = $conn->prepare('INSERT INTO orders (user_id, total, status) VALUES (?, ?, ?)');
    $status = 'pending';
    $stmt->bind_param('ids', $userId, $total, $status);
    $stmt->execute();
    $orderId = (int) $conn->insert_id;

    $stmt = $conn->prepare('INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity) VALUES (?, ?, ?, ?, ?)');

    foreach ($items as $item) {
        $stmt->bind_param('iisdi', $orderId, $item['product_id'], $item['product_name'], $item['unit_price'], $item['quantity']);
        $stmt->execute();
    }

    $conn->commit();
    $_SESSION['cart'] = [];
    flash('success', 'Order placed successfully.');
    redirect_to('user/my_orders.php');
} catch (Throwable $exception) {
    $conn->rollback();
    flash('error', 'Could not place the order. Please try again.');
    redirect_to('user/cart.php');
}

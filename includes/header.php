<?php

require_once __DIR__ . '/functions.php';

$user = current_user();
$flash = consume_flash();
$pageTitle = $pageTitle ?? 'Hibaa Cookss';
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> | Hibaa Cookss</title>
    <link rel="stylesheet" href="<?php echo e(app_url('assets/css/style.css')); ?>">
</head>
<body class="<?php echo e($bodyClass); ?>">
    <header class="navbar">
        <a href="<?php echo e(app_url(home_path_for($user))); ?>" class="logo" aria-label="Hibaa Cookss home">
            <span class="logo-mark">HC</span>
            <span>Hibaa Cookss</span>
        </a>

        <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="main-navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="nav-links" id="main-navigation" data-nav-menu>
            <a class="<?php echo e(active_class(home_path_for($user))); ?>" href="<?php echo e(app_url(home_path_for($user))); ?>">Home</a>

            <?php if ($user && ($user['role'] ?? '') === 'admin') { ?>
                <a class="<?php echo e(active_class('admin/add_product.php')); ?>" href="<?php echo e(app_url('admin/add_product.php')); ?>">Add Product</a>
                <a class="<?php echo e(active_class('admin/orders.php')); ?>" href="<?php echo e(app_url('admin/orders.php')); ?>">Orders</a>
            <?php } elseif ($user) { ?>
                <a class="<?php echo e(active_class('user/cart.php')); ?>" href="<?php echo e(app_url('user/cart.php')); ?>">Cart<?php echo cart_count() ? ' (' . e(cart_count()) . ')' : ''; ?></a>
                <a class="<?php echo e(active_class('user/my_orders.php')); ?>" href="<?php echo e(app_url('user/my_orders.php')); ?>">Orders</a>
            <?php } else { ?>
                <a class="<?php echo e(active_class('auth/login.php')); ?>" href="<?php echo e(app_url('auth/login.php')); ?>">Login</a>
                <a class="<?php echo e(active_class('auth/register.php')); ?>" href="<?php echo e(app_url('auth/register.php')); ?>">Register</a>
            <?php } ?>

            <?php if ($user) { ?>
                <a href="<?php echo e(app_url('auth/logout.php')); ?>">Logout</a>
            <?php } ?>
        </nav>
    </header>

    <?php if ($flash) { ?>
        <div class="flash flash-<?php echo e($flash['type']); ?>" role="status">
            <?php echo e($flash['message']); ?>
        </div>
    <?php } ?>

    <main class="page-shell">

<?php

require_once __DIR__ . '/includes/functions.php';

if (current_user()) {
    redirect_to(home_path_for());
}

$pageTitle = 'Welcome';
$bodyClass = 'landing-page';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Fresh bakery ordering</span>
        <h1>Hibaa Cookss</h1>
        <p>Browse the menu, build a cart, and place bakery orders through a cleaner role-based app.</p>
        <div class="hero-actions">
            <a href="<?php echo e(app_url('auth/login.php')); ?>" class="btn">Login</a>
            <a href="<?php echo e(app_url('auth/register.php')); ?>" class="btn btn-secondary">Create Account</a>
        </div>
    </div>

    <div class="hero-visual" aria-hidden="true">
        <div class="cake-plate">
            <span class="cake-layer layer-top"></span>
            <span class="cake-layer layer-mid"></span>
            <span class="cake-layer layer-bottom"></span>
        </div>
    </div>
</section>

<section class="feature-strip">
    <div>
        <strong>Customers</strong>
        <span>Shop, manage carts, and review orders.</span>
    </div>
    <div>
        <strong>Admins</strong>
        <span>Manage products and order status.</span>
    </div>
    <div>
        <strong>Secure Flow</strong>
        <span>Role checks, prepared statements, and CSRF protection.</span>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

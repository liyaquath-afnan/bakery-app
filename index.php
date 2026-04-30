<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

startSession();

// Redirect already-logged-in users
if (isLoggedIn()) {
    $role = $_SESSION['user_role'];
    header('Location: /' . $role . '/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please fill in all fields.';
    } elseif (login($email, $password)) {
        $role = $_SESSION['user_role'];
        header('Location: /' . $role . '/dashboard.php');
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}

// System messages
$msgMap = [
    'login_required' => 'Please log in to continue.',
    'unauthorized'   => 'You do not have permission to view that page.',
    'logged_out'     => 'You have been logged out.',
];
$sysMsg = $msgMap[$_GET['msg'] ?? ''] ?? '';

renderHeader('Login');
?>

<div class="auth-wrap">
    <!-- Hero Panel -->
    <div class="hero-panel">
        <span class="hero-emoji">🍫</span>
        <h1>The Brownie Bar</h1>
        <p>Artisan brownies crafted with love. Browse, order, and delight — or list your own creations and grow your baking business.</p>
        <br>
        <a href="/register.php" class="btn btn-caramel">Create an Account</a>
    </div>

    <!-- Login Form -->
    <div class="form-box">
        <h2>Welcome back</h2>

        <?php if ($sysMsg): ?>
            <div class="alert alert-info"><?= e($sysMsg) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/index.php">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Login</button>
        </form>

        <p style="margin-top:1.2rem;font-size:.9rem;color:var(--muted);text-align:center;">
            Don't have an account? <a href="/register.php" style="color:var(--caramel);font-weight:600;">Register here</a>
        </p>
        <p style="margin-top:1.2rem;font-size:.78rem;color:var(--muted);text-align:center;border-top:1px solid #eee;padding-top:.8rem;">
            <strong>Demo accounts</strong> (password: <code>password</code>)<br>
            Seller: betty@brownies.com &nbsp;|&nbsp; Buyer: john@example.com
        </p>
    </div>
</div>

<?php renderFooter(); ?>

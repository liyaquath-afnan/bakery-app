<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';

startSession();
if (isLoggedIn()) {
    header('Location: /' . $_SESSION['user_role'] . '/dashboard.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
    $role     = $_POST['role'] ?? '';

    if (!$name || !$email || !$password || !$role) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($role, ['seller', 'buyer'])) {
        $error = 'Invalid role selected.';
    } else {
        if (register($name, $email, $password, $role)) {
            $success = 'Account created! You can now log in.';
        } else {
            $error = 'That email is already registered.';
        }
    }
}

renderHeader('Register');
?>

<div class="auth-wrap">
    <div class="hero-panel">
        <span class="hero-emoji">🎂</span>
        <h1>Join The Brownie Bar</h1>
        <p><strong>Seller?</strong> List your brownies, manage stock, and track every order from your personal dashboard.</p>
        <br>
        <p><strong>Buyer?</strong> Browse a curated selection of artisan brownies and have them delivered to your door.</p>
    </div>

    <div class="form-box">
        <h2>Create account</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= e($success) ?> <a href="/index.php" style="color:var(--success);font-weight:700;">Login →</a></div>
        <?php endif; ?>

        <form method="POST" action="/register.php">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control"
                       value="<?= e($_POST['name'] ?? '') ?>" placeholder="Betty Baker" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="Min. 6 characters" required>
            </div>
            <div class="form-group">
                <label for="confirm">Confirm Password</label>
                <input type="password" id="confirm" name="confirm" class="form-control"
                       placeholder="••••••••" required>
            </div>
            <div class="form-group">
                <label for="role">I want to…</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="">— Select a role —</option>
                    <option value="buyer"  <?= (($_POST['role'] ?? '') === 'buyer')  ? 'selected' : '' ?>>🛒 Buy brownies</option>
                    <option value="seller" <?= (($_POST['role'] ?? '') === 'seller') ? 'selected' : '' ?>>🍫 Sell brownies</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Create Account</button>
        </form>

        <p style="margin-top:1.2rem;font-size:.9rem;color:var(--muted);text-align:center;">
            Already have an account? <a href="/index.php" style="color:var(--caramel);font-weight:600;">Login</a>
        </p>
    </div>
</div>

<?php renderFooter(); ?>

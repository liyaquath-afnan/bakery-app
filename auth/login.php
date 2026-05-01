<?php

require_once __DIR__ . '/../config/db.php';

require_guest();

$errors = [];
$email = '';

if (is_post()) {
    require_valid_csrf('auth/login.php');

    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if ($password === '') {
        $errors[] = 'Enter your password.';
    }

    if (!$errors) {
        $stmt = $conn->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            if (!@session_regenerate_id(true)) {
                if (session_status() !== PHP_SESSION_ACTIVE) {
                    @session_start();
                }

                @session_regenerate_id(false);
            }

            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];

            flash('success', 'Welcome back, ' . $user['name'] . '.');
            redirect_to(home_path_for($_SESSION['user']));
        }

        $errors[] = 'Invalid email or password.';
    }
}

$pageTitle = 'Login';
$bodyClass = 'auth-page';
include __DIR__ . '/../includes/header.php';
?>

<section class="auth-card">
    <div class="section-heading">
        <span class="eyebrow">Account access</span>
        <h1>Login</h1>
        <p>Use your Hibaa Cookss account to continue.</p>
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
            <span>Email</span>
            <input type="email" name="email" value="<?php echo e($email); ?>" placeholder="you@example.com" required>
        </label>

        <label>
            <span>Password</span>
            <input type="password" name="password" placeholder="Your password" required>
        </label>

        <button type="submit" class="btn full-width">Login</button>
    </form>

    <p class="auth-switch">New here? <a href="<?php echo e(app_url('auth/register.php')); ?>">Create an account</a></p>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

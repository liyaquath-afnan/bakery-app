<?php

require_once __DIR__ . '/../config/db.php';

require_guest();

$errors = [];
$name = '';
$email = '';

if (is_post()) {
    require_valid_csrf('auth/register.php');

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if (strlen($name) < 2) {
        $errors[] = 'Enter your full name.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();

        if ($stmt->get_result()->fetch_assoc()) {
            $errors[] = 'That email is already registered.';
        }
    }

    if (!$errors) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user';

        $stmt = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $name, $email, $passwordHash, $role);
        $stmt->execute();

        flash('success', 'Your account is ready. Please log in.');
        redirect_to('auth/login.php');
    }
}

$pageTitle = 'Register';
$bodyClass = 'auth-page';
include __DIR__ . '/../includes/header.php';
?>

<section class="auth-card">
    <div class="section-heading">
        <span class="eyebrow">Join Hibaa Cookss</span>
        <h1>Create Account</h1>
        <p>Customer accounts can browse products, manage a cart, and place orders.</p>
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
            <span>Name</span>
            <input type="text" name="name" value="<?php echo e($name); ?>" placeholder="Your name" required>
        </label>

        <label>
            <span>Email</span>
            <input type="email" name="email" value="<?php echo e($email); ?>" placeholder="you@example.com" required>
        </label>

        <label>
            <span>Password</span>
            <input type="password" name="password" placeholder="At least 8 characters" required>
        </label>

        <label>
            <span>Confirm Password</span>
            <input type="password" name="confirm_password" placeholder="Repeat password" required>
        </label>

        <button type="submit" class="btn full-width">Create Account</button>
    </form>

    <p class="auth-switch">Already registered? <a href="<?php echo e(app_url('auth/login.php')); ?>">Login</a></p>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

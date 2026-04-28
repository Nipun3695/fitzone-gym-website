<?php
$pageTitle = "Login";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: " . (isAdmin() ? SITE_URL . "/admin/dashboard.php" : SITE_URL . "/customer/dashboard.php"));
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email)) $errors[] = "Email is required.";
    if (empty($password)) $errors[] = "Password is required.";

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "SELECT id, full_name, email, password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');

            if ($user['role'] === 'admin') {
                header("Location: " . SITE_URL . "/admin/dashboard.php");
            } else {
                header("Location: " . SITE_URL . "/customer/dashboard.php");
            }
            exit();
        } else {
            $errors[] = "Invalid email or password.";
        }
    }
}
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<section class="auth-section">
    <div class="auth-container">
        <div class="auth-image">
            <div class="auth-overlay">
                <h2>Welcome Back!</h2>
                <p>Log in to manage your bookings, track your progress, and stay connected with FitZone.</p>
            </div>
        </div>

        <div class="auth-form">
            <div class="auth-logo">
                <span class="logo-fit">Fit</span><span class="logo-zone">Zone</span>
            </div>
            <h2>Sign In</h2>
            <p class="auth-sub">Don't have an account? <a href="<?= SITE_URL ?>/auth/register.php">Join Now</a></p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $e): ?><p><?= $e ?></p><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <div class="input-icon">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        <span class="toggle-pw" onclick="togglePassword('password')"><i class="fas fa-eye"></i></span>
                    </div>
                </div>

                <div class="form-row">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="<?= SITE_URL ?>/auth/forgot_password.php" class="forgot-link">Forgot Password?</a>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Sign In</button>
            </form>
        </div>
    </div>
</section>

<script>
function togglePassword(id) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>

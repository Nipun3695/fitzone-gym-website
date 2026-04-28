<?php
$pageTitle = "My Profile";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireCustomer();

$userId = $_SESSION['user_id'];
$errors = [];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $userId"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $phone     = sanitize($_POST['phone'] ?? '');
    $address   = sanitize($_POST['address'] ?? '');
    $new_pass  = $_POST['new_password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    if (empty($full_name)) $errors[] = "Full name is required.";
    if (!empty($new_pass) && strlen($new_pass) < 6) $errors[] = "New password must be at least 6 characters.";
    if (!empty($new_pass) && $new_pass !== $confirm) $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        if (!empty($new_pass)) {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "UPDATE users SET full_name=?, phone=?, address=?, password=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssssi", $full_name, $phone, $address, $hashed, $userId);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE users SET full_name=?, phone=?, address=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssi", $full_name, $phone, $address, $userId);
        }
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['full_name'] = $full_name;
            setFlash('success', 'Profile updated successfully!');
            header("Location: " . SITE_URL . "/customer/profile.php");
            exit();
        } else {
            $errors[] = "Update failed. Please try again.";
        }
    }
}
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-logo"><span><span class="logo-fit">Fit</span><span class="logo-zone">Zone</span></span></div>
        <nav class="sidebar-nav">
            <span class="sidebar-section">Main</span>
            <a href="<?= SITE_URL ?>/customer/dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="<?= SITE_URL ?>/customer/profile.php" class="active"><i class="fas fa-user"></i> My Profile</a>
            <span class="sidebar-section">Classes</span>
            <a href="<?= SITE_URL ?>/customer/book_class.php"><i class="fas fa-plus-circle"></i> Book a Class</a>
            <a href="<?= SITE_URL ?>/customer/my_bookings.php"><i class="fas fa-calendar-check"></i> My Bookings</a>
            <span class="sidebar-section">Support</span>
            <a href="<?= SITE_URL ?>/customer/submit_query.php"><i class="fas fa-question-circle"></i> Submit Query</a>
            <a href="<?= SITE_URL ?>/customer/my_queries.php"><i class="fas fa-inbox"></i> My Queries</a>
            <span class="sidebar-section">Explore</span>
            <a href="<?= SITE_URL ?>/pages/membership.php"><i class="fas fa-crown"></i> Membership</a>
            <a href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>My Profile</h1>
            <p>Update your personal information and password.</p>
        </div>

        <div style="display:grid; grid-template-columns:1fr 280px; gap:28px; align-items:start;">
            <!-- Edit Form -->
            <div class="table-container" style="padding:32px;">
                <h3 style="margin-bottom:24px;">Personal Information</h3>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error"><?php foreach ($errors as $e): ?><p><?= $e ?></p><?php endforeach; ?></div>
                <?php endif; ?>
                <form method="POST" novalidate>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email Address</label>
                        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:#f8f9fa; cursor:not-allowed;">
                        <small style="color:var(--gray);">Email cannot be changed.</small>
                    </div>
                    <div class="form-cols">
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Phone</label>
                            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Address</label>
                            <input type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                        </div>
                    </div>

                    <hr style="margin: 24px 0; border-color:var(--border);">
                    <h4 style="margin-bottom:16px;">Change Password <span style="font-size:0.85rem; font-weight:400; color:var(--gray);">(leave blank to keep current)</span></h4>

                    <div class="form-cols">
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> New Password</label>
                            <input type="password" name="new_password" placeholder="Min. 6 characters">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Confirm Password</label>
                            <input type="password" name="confirm_password" placeholder="Repeat new password">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                </form>
            </div>

            <!-- Profile Card -->
            <div class="card" style="padding:28px; text-align:center;">
                <div style="width:90px; height:90px; border-radius:50%; background:var(--primary); display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:2rem; color:white; font-weight:700;">
                    <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                </div>
                <h3><?= htmlspecialchars($user['full_name']) ?></h3>
                <p style="color:var(--primary); font-size:0.85rem; font-weight:600; text-transform:uppercase; margin-bottom:16px;">Member</p>
                <div style="font-size:0.85rem; color:var(--gray); text-align:left; line-height:2;">
                    <p><i class="fas fa-envelope" style="width:20px; color:var(--primary);"></i> <?= htmlspecialchars($user['email']) ?></p>
                    <p><i class="fas fa-phone" style="width:20px; color:var(--primary);"></i> <?= htmlspecialchars($user['phone'] ?? 'Not set') ?></p>
                    <p><i class="fas fa-calendar" style="width:20px; color:var(--primary);"></i> Joined <?= date('M Y', strtotime($user['created_at'])) ?></p>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
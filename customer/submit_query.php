<?php
$pageTitle = "Submit Query";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireCustomer();

$userId = $_SESSION['user_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($subject)) $errors[] = "Subject is required.";
    if (empty($message)) $errors[] = "Message is required.";
    if (strlen($message) < 20) $errors[] = "Message must be at least 20 characters.";

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO queries (user_id, subject, message) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iss", $userId, $subject, $message);
        if (mysqli_stmt_execute($stmt)) {
            setFlash('success', 'Your query has been submitted. We will respond shortly!');
            header("Location: " . SITE_URL . "/customer/my_queries.php");
            exit();
        } else {
            $errors[] = "Failed to submit query. Please try again.";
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
            <a href="<?= SITE_URL ?>/customer/profile.php"><i class="fas fa-user"></i> My Profile</a>
            <span class="sidebar-section">Classes</span>
            <a href="<?= SITE_URL ?>/customer/book_class.php"><i class="fas fa-plus-circle"></i> Book a Class</a>
            <a href="<?= SITE_URL ?>/customer/my_bookings.php"><i class="fas fa-calendar-check"></i> My Bookings</a>
            <span class="sidebar-section">Support</span>
            <a href="<?= SITE_URL ?>/customer/submit_query.php" class="active"><i class="fas fa-question-circle"></i> Submit Query</a>
            <a href="<?= SITE_URL ?>/customer/my_queries.php"><i class="fas fa-inbox"></i> My Queries</a>
            <span class="sidebar-section">Explore</span>
            <a href="<?= SITE_URL ?>/pages/membership.php"><i class="fas fa-crown"></i> Membership</a>
            <a href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Submit a Query</h1>
            <p>Have a question or concern? Send it to our admin team and we'll get back to you.</p>
        </div>

        <div style="display:grid; grid-template-columns:1fr 340px; gap:28px; align-items:start;">
            <!-- Form -->
            <div class="table-container" style="padding:32px;">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error"><?php foreach ($errors as $e): ?><p><?= $e ?></p><?php endforeach; ?></div>
                <?php endif; ?>

                <form method="POST" novalidate>
                    <div class="form-group">
                        <label for="subject"><i class="fas fa-tag"></i> Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="What is your query about?"
                               value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="message"><i class="fas fa-comment"></i> Message</label>
                        <textarea id="message" name="message" placeholder="Describe your query in detail (min. 20 characters)..." style="min-height:180px;" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit Query
                    </button>
                </form>
            </div>

            <!-- Info Panel -->
            <div>
                <div class="card" style="padding:24px; margin-bottom:20px;">
                    <h4 style="margin-bottom:16px;"><i class="fas fa-info-circle" style="color:var(--primary);"></i> How It Works</h4>
                    <ol style="padding-left:20px; color:var(--gray); font-size:0.9rem; line-height:2;">
                        <li>Submit your query with a clear subject</li>
                        <li>Our admin team will review it</li>
                        <li>You'll receive a reply in your queries inbox</li>
                        <li>Typical response time: 24 hours</li>
                    </ol>
                </div>
                <div class="card" style="padding:24px;">
                    <h4 style="margin-bottom:16px;"><i class="fas fa-headset" style="color:var(--primary);"></i> Other Ways to Reach Us</h4>
                    <p style="font-size:0.9rem; color:var(--gray); line-height:1.8;">
                        <i class="fas fa-phone" style="color:var(--primary);"></i> +94 37 123 4567<br>
                        <i class="fas fa-envelope" style="color:var(--primary);"></i> info@fitzone.lk<br>
                        <i class="fas fa-map-marker-alt" style="color:var(--primary);"></i> 123 Fitness Street, Kurunegala
                    </p>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
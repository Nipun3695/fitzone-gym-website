<?php
$pageTitle = "My Dashboard";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireCustomer();

$userId = $_SESSION['user_id'];

// Stats
$bookings_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM bookings WHERE user_id = $userId"))[0];
$queries_count  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM queries WHERE user_id = $userId"))[0];
$open_queries   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM queries WHERE user_id = $userId AND status = 'open'"))[0];
$subscription   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT s.*, m.name as plan FROM subscriptions s JOIN memberships m ON s.membership_id = m.id WHERE s.user_id = $userId AND s.status = 'active' ORDER BY s.created_at DESC LIMIT 1"));

// Recent bookings
$recent_bookings = mysqli_query($conn, "SELECT b.*, c.name as class_name, c.schedule_day, c.schedule_time FROM bookings b JOIN classes c ON b.class_id = c.id WHERE b.user_id = $userId ORDER BY b.created_at DESC LIMIT 5");

// Recent queries
$recent_queries = mysqli_query($conn, "SELECT * FROM queries WHERE user_id = $userId ORDER BY created_at DESC LIMIT 5");
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="dashboard-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <span><span class="logo-fit">Fit</span><span class="logo-zone">Zone</span></span>
        </div>
        <nav class="sidebar-nav">
            <span class="sidebar-section">Main</span>
            <a href="<?= SITE_URL ?>/customer/dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="<?= SITE_URL ?>/customer/profile.php"><i class="fas fa-user"></i> My Profile</a>

            <span class="sidebar-section">Classes</span>
            <a href="<?= SITE_URL ?>/customer/book_class.php"><i class="fas fa-plus-circle"></i> Book a Class</a>
            <a href="<?= SITE_URL ?>/customer/my_bookings.php"><i class="fas fa-calendar-check"></i> My Bookings</a>

            <span class="sidebar-section">Support</span>
            <a href="<?= SITE_URL ?>/customer/submit_query.php"><i class="fas fa-question-circle"></i> Submit Query</a>
            <a href="<?= SITE_URL ?>/customer/my_queries.php"><i class="fas fa-inbox"></i> My Queries</a>

            <span class="sidebar-section">Explore</span>
            <a href="<?= SITE_URL ?>/pages/classes.php"><i class="fas fa-dumbbell"></i> All Classes</a>
            <a href="<?= SITE_URL ?>/pages/membership.php"><i class="fas fa-crown"></i> Membership</a>
            <a href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Welcome back, <?= htmlspecialchars($_SESSION['full_name']) ?>! 👋</h1>
            <p>Here's a summary of your FitZone activity.</p>
        </div>

        <!-- Stats -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon red"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-info"><h3><?= $bookings_count ?></h3><p>Total Bookings</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-inbox"></i></div>
                <div class="stat-info"><h3><?= $queries_count ?></h3><p>Total Queries</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-question-circle"></i></div>
                <div class="stat-info"><h3><?= $open_queries ?></h3><p>Open Queries</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-crown"></i></div>
                <div class="stat-info">
                    <h3 style="font-size:1rem;"><?= $subscription ? htmlspecialchars($subscription['plan']) : 'None' ?></h3>
                    <p>Membership</p>
                </div>
            </div>
        </div>

        <div class="grid-2" style="gap:24px;">
            <!-- Recent Bookings -->
            <div class="table-container">
                <div class="table-header">
                    <h3>Recent Bookings</h3>
                    <a href="<?= SITE_URL ?>/customer/my_bookings.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <table>
                    <thead><tr><th>Class</th><th>Day / Time</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (mysqli_num_rows($recent_bookings) === 0): ?>
                        <tr><td colspan="3" style="text-align:center; color:var(--gray);">No bookings yet. <a href="<?= SITE_URL ?>/customer/book_class.php">Book a class!</a></td></tr>
                    <?php else: while ($b = mysqli_fetch_assoc($recent_bookings)): ?>
                        <tr>
                            <td><?= htmlspecialchars($b['class_name']) ?></td>
                            <td><?= $b['schedule_day'] ?> <?= date('H:i', strtotime($b['schedule_time'])) ?></td>
                            <td><span class="badge badge-<?= $b['status'] === 'confirmed' ? 'success' : ($b['status'] === 'cancelled' ? 'danger' : 'warning') ?>"><?= ucfirst($b['status']) ?></span></td>
                        </tr>
                    <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Recent Queries -->
            <div class="table-container">
                <div class="table-header">
                    <h3>Recent Queries</h3>
                    <a href="<?= SITE_URL ?>/customer/submit_query.php" class="btn btn-primary btn-sm">New Query</a>
                </div>
                <table>
                    <thead><tr><th>Subject</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php if (mysqli_num_rows($recent_queries) === 0): ?>
                        <tr><td colspan="3" style="text-align:center; color:var(--gray);">No queries yet.</td></tr>
                    <?php else: while ($q = mysqli_fetch_assoc($recent_queries)): ?>
                        <tr>
                            <td><?= htmlspecialchars(substr($q['subject'], 0, 40)) ?></td>
                            <td><span class="badge badge-<?= $q['status'] === 'replied' ? 'success' : ($q['status'] === 'closed' ? 'secondary' : 'warning') ?>"><?= ucfirst($q['status']) ?></span></td>
                            <td><?= date('M d', strtotime($q['created_at'])) ?></td>
                        </tr>
                    <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>

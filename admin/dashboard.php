<?php
$pageTitle = "Admin Dashboard";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireAdmin();

// Stats
$total_users     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role = 'customer'"))[0];
$total_bookings  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM bookings"))[0];
$open_queries    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM queries WHERE status = 'open'"))[0];
$total_classes   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM classes WHERE is_active = 1"))[0];

// Recent bookings
$recent_bookings = mysqli_query($conn, "SELECT b.*, u.full_name, c.name as class_name FROM bookings b JOIN users u ON b.user_id = u.id JOIN classes c ON b.class_id = c.id ORDER BY b.created_at DESC LIMIT 8");

// Recent queries
$recent_queries = mysqli_query($conn, "SELECT q.*, u.full_name FROM queries q JOIN users u ON q.user_id = u.id ORDER BY q.created_at DESC LIMIT 8");
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="dashboard-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <span><span class="logo-fit">Fit</span><span class="logo-zone">Zone</span> Admin</span>
        </div>
        <nav class="sidebar-nav">
            <span class="sidebar-section">Overview</span>
            <a href="<?= SITE_URL ?>/admin/dashboard.php" class="active"><i class="fas fa-chart-pie"></i> Dashboard</a>

            <span class="sidebar-section">Manage</span>
            <a href="<?= SITE_URL ?>/admin/manage_users.php"><i class="fas fa-users"></i> Users</a>
            <a href="<?= SITE_URL ?>/admin/manage_classes.php"><i class="fas fa-dumbbell"></i> Classes</a>
            <a href="<?= SITE_URL ?>/admin/manage_trainers.php"><i class="fas fa-user-tie"></i> Trainers</a>
            <a href="<?= SITE_URL ?>/admin/manage_memberships.php"><i class="fas fa-crown"></i> Memberships</a>
            <a href="<?= SITE_URL ?>/admin/manage_blog.php"><i class="fas fa-blog"></i> Blog Posts</a>

            <span class="sidebar-section">Operations</span>
            <a href="<?= SITE_URL ?>/admin/view_appointments.php"><i class="fas fa-calendar"></i> Appointments</a>
            <a href="<?= SITE_URL ?>/admin/respond_query.php"><i class="fas fa-comments"></i> Queries <?php if($open_queries > 0): ?><span class="badge badge-danger" style="margin-left:4px;"><?= $open_queries ?></span><?php endif; ?></a>
            <a href="<?= SITE_URL ?>/admin/reports.php"><i class="fas fa-chart-bar"></i> Reports</a>

            <span class="sidebar-section">Account</span>
            <a href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <!-- Main -->
    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <p>Welcome back, <?= htmlspecialchars($_SESSION['full_name']) ?>. Here's what's happening at FitZone today.</p>
        </div>

        <!-- Stats -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                <div class="stat-info"><h3><?= $total_users ?></h3><p>Total Members</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-info"><h3><?= $total_bookings ?></h3><p>Total Bookings</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-comments"></i></div>
                <div class="stat-info"><h3><?= $open_queries ?></h3><p>Open Queries</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-dumbbell"></i></div>
                <div class="stat-info"><h3><?= $total_classes ?></h3><p>Active Classes</p></div>
            </div>
        </div>

        <div class="grid-2" style="gap:24px;">
            <!-- Recent Bookings -->
            <div class="table-container">
                <div class="table-header">
                    <h3>Recent Bookings</h3>
                    <a href="<?= SITE_URL ?>/admin/view_appointments.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <table>
                    <thead><tr><th>Member</th><th>Class</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php while ($b = mysqli_fetch_assoc($recent_bookings)): ?>
                        <tr>
                            <td><?= htmlspecialchars($b['full_name']) ?></td>
                            <td><?= htmlspecialchars($b['class_name']) ?></td>
                            <td><span class="badge badge-<?= $b['status'] === 'confirmed' ? 'success' : ($b['status'] === 'cancelled' ? 'danger' : 'warning') ?>"><?= ucfirst($b['status']) ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Recent Queries -->
            <div class="table-container">
                <div class="table-header">
                    <h3>Pending Queries</h3>
                    <a href="<?= SITE_URL ?>/admin/respond_query.php" class="btn btn-primary btn-sm">Respond</a>
                </div>
                <table>
                    <thead><tr><th>Member</th><th>Subject</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php while ($q = mysqli_fetch_assoc($recent_queries)): ?>
                        <tr>
                            <td><?= htmlspecialchars($q['full_name']) ?></td>
                            <td><?= htmlspecialchars(substr($q['subject'], 0, 35)) ?></td>
                            <td><span class="badge badge-<?= $q['status'] === 'replied' ? 'success' : ($q['status'] === 'closed' ? 'secondary' : 'warning') ?>"><?= ucfirst($q['status']) ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>

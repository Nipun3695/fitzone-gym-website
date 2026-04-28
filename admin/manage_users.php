<?php
$pageTitle = "Manage Users";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireAdmin();

// Delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $id AND role = 'customer'");
    setFlash('success', 'User deleted.');
    header("Location: " . SITE_URL . "/admin/manage_users.php"); exit();
}

$search = sanitize($_GET['search'] ?? '');
$sql = "SELECT u.*, (SELECT COUNT(*) FROM bookings WHERE user_id=u.id) as booking_count FROM users u WHERE u.role='customer'";
if ($search) $sql .= " AND (u.full_name LIKE '%$search%' OR u.email LIKE '%$search%')";
$sql .= " ORDER BY u.created_at DESC";
$users = mysqli_query($conn, $sql);
$total = mysqli_num_rows($users);
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-logo"><span><span class="logo-fit">Fit</span><span class="logo-zone">Zone</span> Admin</span></div>
        <nav class="sidebar-nav">
            <span class="sidebar-section">Overview</span>
            <a href="<?= SITE_URL ?>/admin/dashboard.php"><i class="fas fa-chart-pie"></i> Dashboard</a>
            <span class="sidebar-section">Manage</span>
            <a href="<?= SITE_URL ?>/admin/manage_users.php" class="active"><i class="fas fa-users"></i> Users</a>
            <a href="<?= SITE_URL ?>/admin/manage_classes.php"><i class="fas fa-dumbbell"></i> Classes</a>
            <a href="<?= SITE_URL ?>/admin/manage_trainers.php"><i class="fas fa-user-tie"></i> Trainers</a>
            <a href="<?= SITE_URL ?>/admin/manage_memberships.php"><i class="fas fa-crown"></i> Memberships</a>
            <a href="<?= SITE_URL ?>/admin/manage_blog.php"><i class="fas fa-blog"></i> Blog Posts</a>
            <span class="sidebar-section">Operations</span>
            <a href="<?= SITE_URL ?>/admin/view_appointments.php"><i class="fas fa-calendar"></i> Appointments</a>
            <a href="<?= SITE_URL ?>/admin/respond_query.php"><i class="fas fa-comments"></i> Queries</a>
            <a href="<?= SITE_URL ?>/admin/reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
            <span class="sidebar-section">Account</span>
            <a href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Manage Members</h1>
            <p><?= $total ?> registered member(s).</p>
        </div>

        <!-- Search -->
        <form method="GET" style="display:flex; gap:10px; margin-bottom:24px;">
            <input type="text" name="search" placeholder="Search by name or email..." value="<?= htmlspecialchars($search) ?>" style="flex:1; padding:10px 16px; border:2px solid var(--border); border-radius:8px; font-size:0.95rem; outline:none;">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if ($search): ?><a href="?" class="btn btn-outline">Clear</a><?php endif; ?>
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Joined</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php if ($total === 0): ?>
                    <tr><td colspan="7" style="text-align:center; padding:40px; color:var(--gray);">No members found.</td></tr>
                <?php else: $i=1; while ($u = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:36px; height:36px; border-radius:50%; background:var(--primary); display:flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:0.85rem; flex-shrink:0;">
                                    <?= strtoupper(substr($u['full_name'],0,1)) ?>
                                </div>
                                <?= htmlspecialchars($u['full_name']) ?>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['phone'] ?? '—') ?></td>
                        <td><span class="badge badge-info"><?= $u['booking_count'] ?></span></td>
                        <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Delete this user? This will remove all their bookings and queries.">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
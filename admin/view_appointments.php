<?php
$pageTitle = "View Appointments";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireAdmin();

// Update status
if (isset($_GET['confirm']) && is_numeric($_GET['confirm'])) {
    mysqli_query($conn, "UPDATE bookings SET status='confirmed' WHERE id=" . (int)$_GET['confirm']);
    setFlash('success', 'Booking confirmed.'); header("Location: " . SITE_URL . "/admin/view_appointments.php"); exit();
}
if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {
    $bid = (int)$_GET['cancel'];
    $b = mysqli_fetch_assoc(mysqli_query($conn, "SELECT class_id FROM bookings WHERE id=$bid"));
    mysqli_query($conn, "UPDATE bookings SET status='cancelled' WHERE id=$bid");
    if ($b) mysqli_query($conn, "UPDATE classes SET current_enrolled = current_enrolled - 1 WHERE id={$b['class_id']} AND current_enrolled > 0");
    setFlash('success', 'Booking cancelled.'); header("Location: " . SITE_URL . "/admin/view_appointments.php"); exit();
}

$filter = sanitize($_GET['status'] ?? '');
$search = sanitize($_GET['search'] ?? '');
$sql = "SELECT b.*, u.full_name, u.email, c.name as class_name, c.category, c.schedule_day, c.schedule_time
        FROM bookings b
        JOIN users u ON b.user_id=u.id
        JOIN classes c ON b.class_id=c.id
        WHERE 1=1";
if ($filter) $sql .= " AND b.status='$filter'";
if ($search) $sql .= " AND (u.full_name LIKE '%$search%' OR c.name LIKE '%$search%')";
$sql .= " ORDER BY b.created_at DESC";
$bookings = mysqli_query($conn, $sql);
$total = mysqli_num_rows($bookings);
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-logo"><span><span class="logo-fit">Fit</span><span class="logo-zone">Zone</span> Admin</span></div>
        <nav class="sidebar-nav">
            <span class="sidebar-section">Overview</span>
            <a href="<?= SITE_URL ?>/admin/dashboard.php"><i class="fas fa-chart-pie"></i> Dashboard</a>
            <span class="sidebar-section">Manage</span>
            <a href="<?= SITE_URL ?>/admin/manage_users.php"><i class="fas fa-users"></i> Users</a>
            <a href="<?= SITE_URL ?>/admin/manage_classes.php"><i class="fas fa-dumbbell"></i> Classes</a>
            <a href="<?= SITE_URL ?>/admin/manage_trainers.php"><i class="fas fa-user-tie"></i> Trainers</a>
            <a href="<?= SITE_URL ?>/admin/manage_memberships.php"><i class="fas fa-crown"></i> Memberships</a>
            <a href="<?= SITE_URL ?>/admin/manage_blog.php"><i class="fas fa-blog"></i> Blog Posts</a>
            <span class="sidebar-section">Operations</span>
            <a href="<?= SITE_URL ?>/admin/view_appointments.php" class="active"><i class="fas fa-calendar"></i> Appointments</a>
            <a href="<?= SITE_URL ?>/admin/respond_query.php"><i class="fas fa-comments"></i> Queries</a>
            <a href="<?= SITE_URL ?>/admin/reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
            <span class="sidebar-section">Account</span>
            <a href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="dashboard-header"><h1>Appointments</h1><p><?= $total ?> booking(s) found.</p></div>

        <div style="display:flex; gap:10px; margin-bottom:16px; flex-wrap:wrap;">
            <?php foreach([''=>'All','pending'=>'Pending','confirmed'=>'Confirmed','cancelled'=>'Cancelled'] as $val=>$label): ?>
            <a href="?status=<?=$val?>&search=<?=urlencode($search)?>" class="btn <?=$filter===$val?'btn-primary':'btn-outline'?> btn-sm"><?=$label?></a>
            <?php endforeach; ?>
        </div>

        <form method="GET" style="display:flex; gap:10px; margin-bottom:24px;">
            <input type="hidden" name="status" value="<?= htmlspecialchars($filter) ?>">
            <input type="text" name="search" placeholder="Search member or class..." value="<?= htmlspecialchars($search) ?>" style="flex:1; padding:10px 16px; border:2px solid var(--border); border-radius:8px; font-size:0.95rem; outline:none;">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        <div class="table-container">
            <table>
                <thead><tr><th>#</th><th>Member</th><th>Class</th><th>Schedule</th><th>Booking Date</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if ($total === 0): ?>
                    <tr><td colspan="7" style="text-align:center; padding:40px; color:var(--gray);">No bookings found.</td></tr>
                <?php else: $i=1; while ($b = mysqli_fetch_assoc($bookings)): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <strong><?= htmlspecialchars($b['full_name']) ?></strong><br>
                            <small style="color:var(--gray);"><?= htmlspecialchars($b['email']) ?></small>
                        </td>
                        <td>
                            <?= htmlspecialchars($b['class_name']) ?><br>
                            <small style="color:var(--gray);"><?= ucfirst($b['category']) ?></small>
                        </td>
                        <td><?= $b['schedule_day'] ?> <?= date('H:i', strtotime($b['schedule_time'])) ?></td>
                        <td><?= date('M d, Y', strtotime($b['booking_date'])) ?></td>
                        <td><span class="badge badge-<?= $b['status']==='confirmed'?'success':($b['status']==='cancelled'?'danger':'warning') ?>"><?= ucfirst($b['status']) ?></span></td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            <?php if ($b['status'] === 'pending'): ?>
                                <a href="?confirm=<?=$b['id']?>&status=<?=$filter?>" class="btn btn-success btn-sm">Confirm</a>
                                <a href="?cancel=<?=$b['id']?>&status=<?=$filter?>" class="btn btn-danger btn-sm" data-confirm="Cancel this booking?">Cancel</a>
                            <?php elseif ($b['status'] === 'confirmed'): ?>
                                <a href="?cancel=<?=$b['id']?>&status=<?=$filter?>" class="btn btn-danger btn-sm" data-confirm="Cancel this booking?">Cancel</a>
                            <?php else: ?>
                                <span style="color:var(--gray); font-size:0.85rem;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
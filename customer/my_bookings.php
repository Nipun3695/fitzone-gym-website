<?php
$pageTitle = "My Bookings";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireCustomer();

$userId = $_SESSION['user_id'];

// Cancel booking
if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {
    $bid = (int)$_GET['cancel'];
    $booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bookings WHERE id = $bid AND user_id = $userId"));
    if ($booking && $booking['status'] === 'pending') {
        mysqli_query($conn, "UPDATE bookings SET status = 'cancelled' WHERE id = $bid");
        mysqli_query($conn, "UPDATE classes SET current_enrolled = current_enrolled - 1 WHERE id = {$booking['class_id']}");
        setFlash('success', 'Booking cancelled successfully.');
    } else {
        setFlash('error', 'Cannot cancel this booking.');
    }
    header("Location: " . SITE_URL . "/customer/my_bookings.php");
    exit();
}

// Filter
$filter = sanitize($_GET['status'] ?? '');
$sql = "SELECT b.*, c.name as class_name, c.category, c.schedule_day, c.schedule_time, c.duration_minutes, t.name as trainer_name
        FROM bookings b
        JOIN classes c ON b.class_id = c.id
        LEFT JOIN trainers t ON c.trainer_id = t.id
        WHERE b.user_id = $userId";
if ($filter) $sql .= " AND b.status = '$filter'";
$sql .= " ORDER BY b.created_at DESC";
$bookings = mysqli_query($conn, $sql);
$total = mysqli_num_rows($bookings);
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
            <a href="<?= SITE_URL ?>/customer/my_bookings.php" class="active"><i class="fas fa-calendar-check"></i> My Bookings</a>
            <span class="sidebar-section">Support</span>
            <a href="<?= SITE_URL ?>/customer/submit_query.php"><i class="fas fa-question-circle"></i> Submit Query</a>
            <a href="<?= SITE_URL ?>/customer/my_queries.php"><i class="fas fa-inbox"></i> My Queries</a>
            <span class="sidebar-section">Explore</span>
            <a href="<?= SITE_URL ?>/pages/membership.php"><i class="fas fa-crown"></i> Membership</a>
            <a href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="dashboard-header" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
            <div>
                <h1>My Bookings</h1>
                <p><?= $total ?> booking(s) found.</p>
            </div>
            <a href="<?= SITE_URL ?>/customer/book_class.php" class="btn btn-primary"><i class="fas fa-plus"></i> Book New Class</a>
        </div>

        <!-- Filter Tabs -->
        <div style="display:flex; gap:10px; margin-bottom:24px; flex-wrap:wrap;">
            <?php foreach ([''=>'All','pending'=>'Pending','confirmed'=>'Confirmed','cancelled'=>'Cancelled'] as $val=>$label): ?>
            <a href="?status=<?= $val ?>" class="btn <?= $filter===$val ? 'btn-primary' : 'btn-outline' ?> btn-sm"><?= $label ?></a>
            <?php endforeach; ?>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Class</th>
                        <th>Trainer</th>
                        <th>Schedule</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($total === 0): ?>
                    <tr><td colspan="7" style="text-align:center; padding:40px; color:var(--gray);">
                        No bookings found. <a href="<?= SITE_URL ?>/customer/book_class.php" style="color:var(--primary);">Book a class now!</a>
                    </td></tr>
                <?php else: $i = 1; while ($b = mysqli_fetch_assoc($bookings)): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <strong><?= htmlspecialchars($b['class_name']) ?></strong><br>
                            <small style="color:var(--gray);"><?= ucfirst($b['category']) ?> · <?= $b['duration_minutes'] ?> min</small>
                        </td>
                        <td><?= htmlspecialchars($b['trainer_name'] ?? 'TBA') ?></td>
                        <td><?= $b['schedule_day'] ?> at <?= date('H:i', strtotime($b['schedule_time'])) ?></td>
                        <td><?= date('M d, Y', strtotime($b['booking_date'])) ?></td>
                        <td><span class="badge badge-<?= $b['status'] === 'confirmed' ? 'success' : ($b['status'] === 'cancelled' ? 'danger' : 'warning') ?>"><?= ucfirst($b['status']) ?></span></td>
                        <td>
                            <?php if ($b['status'] === 'pending'): ?>
                                <a href="?cancel=<?= $b['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Cancel this booking?">Cancel</a>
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
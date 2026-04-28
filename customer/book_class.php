<?php
$pageTitle = "Book a Class";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireCustomer();

$userId = $_SESSION['user_id'];
$errors = [];
$success = false;

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_id     = (int)($_POST['class_id'] ?? 0);
    $booking_date = sanitize($_POST['booking_date'] ?? '');
    $notes        = sanitize($_POST['notes'] ?? '');

    if (!$class_id)       $errors[] = "Please select a class.";
    if (empty($booking_date)) $errors[] = "Please select a booking date.";
    if (!empty($booking_date) && strtotime($booking_date) < strtotime('today')) $errors[] = "Booking date must be today or in the future.";

    if (empty($errors)) {
        // Check if already booked
        $check = mysqli_prepare($conn, "SELECT id FROM bookings WHERE user_id = ? AND class_id = ? AND booking_date = ? AND status != 'cancelled'");
        mysqli_stmt_bind_param($check, "iis", $userId, $class_id, $booking_date);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $errors[] = "You have already booked this class on that date.";
        } else {
            // Check capacity
            $cap = mysqli_fetch_assoc(mysqli_query($conn, "SELECT max_capacity, current_enrolled FROM classes WHERE id = $class_id"));
            if ($cap['current_enrolled'] >= $cap['max_capacity']) {
                $errors[] = "Sorry, this class is fully booked.";
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, class_id, booking_date, notes, status) VALUES (?, ?, ?, ?, 'pending')");
                mysqli_stmt_bind_param($stmt, "iiss", $userId, $class_id, $booking_date, $notes);
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_query($conn, "UPDATE classes SET current_enrolled = current_enrolled + 1 WHERE id = $class_id");
                    setFlash('success', 'Class booked successfully! Check your bookings for status updates.');
                    header("Location: " . SITE_URL . "/customer/my_bookings.php");
                    exit();
                } else {
                    $errors[] = "Booking failed. Please try again.";
                }
            }
        }
    }
}

// Fetch all active classes
$filter = sanitize($_GET['cat'] ?? '');
$sql = "SELECT c.*, t.name as trainer_name FROM classes c LEFT JOIN trainers t ON c.trainer_id = t.id WHERE c.is_active = 1";
if ($filter) $sql .= " AND c.category = '$filter'";
$sql .= " ORDER BY c.schedule_day, c.schedule_time";
$classes = mysqli_query($conn, $sql);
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
            <a href="<?= SITE_URL ?>/customer/book_class.php" class="active"><i class="fas fa-plus-circle"></i> Book a Class</a>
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
            <h1>Book a Class</h1>
            <p>Browse available classes and reserve your spot.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error"><?php foreach ($errors as $e): ?><p><?= $e ?></p><?php endforeach; ?></div>
        <?php endif; ?>

        <!-- Filter -->
        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:28px;">
            <?php foreach ([''=>'All Classes','cardio'=>'Cardio','strength'=>'Strength','yoga'=>'Yoga','zumba'=>'Zumba','crossfit'=>'CrossFit','pilates'=>'Pilates'] as $val=>$label): ?>
            <a href="?cat=<?= $val ?>" class="btn <?= $filter===$val ? 'btn-primary' : 'btn-outline' ?> btn-sm"><?= $label ?></a>
            <?php endforeach; ?>
        </div>

        <!-- Classes Grid -->
        <div class="grid-3" style="margin-bottom:40px;">
        <?php while ($class = mysqli_fetch_assoc($classes)): 
            $spots_left = $class['max_capacity'] - $class['current_enrolled'];
        ?>
            <div class="card">
                <div style="position:relative;">
                    <div style="position:relative; height:180px; overflow:hidden; display:flex; align-items:center; justify-content:center; background:#10131a;">
                        <?php
                            $imgMap = ['cardio'=>'cardio.jpg', 'strength'=>'strength.jpg', 'yoga'=>'yoga.jpg', 'zumba'=>'zumba.jpg', 'crossfit'=>'crossfit.jpg'];
                            $imgFile = isset($imgMap[strtolower($class['category'])]) ? $imgMap[strtolower($class['category'])] : 'default.jpg';
                        ?>
                        <img src="<?= SITE_URL ?>/assets/images/classes/<?= $imgFile ?>" alt="<?= htmlspecialchars($class['category']) ?>" style="width:100%; height:100%; object-fit:cover; opacity:0.8;">
                    </div>
                    <span class="class-badge"><?= ucfirst($class['category']) ?></span>
                    <?php if ($spots_left <= 3 && $spots_left > 0): ?>
                        <span style="position:absolute;top:14px;right:14px;background:var(--accent);color:white;padding:4px 10px;border-radius:50px;font-size:0.72rem;font-weight:700;">Only <?= $spots_left ?> left!</span>
                    <?php elseif ($spots_left === 0): ?>
                        <span style="position:absolute;top:14px;right:14px;background:#6c757d;color:white;padding:4px 10px;border-radius:50px;font-size:0.72rem;font-weight:700;">Full</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($class['name']) ?></h3>
                    <div class="class-meta">
                        <span><i class="fas fa-user"></i> <?= htmlspecialchars($class['trainer_name'] ?? 'TBA') ?></span>
                        <span><i class="fas fa-clock"></i> <?= $class['duration_minutes'] ?> min</span>
                    </div>
                    <div class="class-meta">
                        <span><i class="fas fa-calendar"></i> <?= $class['schedule_day'] ?></span>
                        <span><i class="fas fa-hourglass-start"></i> <?= date('H:i', strtotime($class['schedule_time'])) ?></span>
                        <span><i class="fas fa-users"></i> <?= $spots_left ?>/<?= $class['max_capacity'] ?> spots</span>
                    </div>
                    <p class="card-text"><?= htmlspecialchars(substr($class['description'], 0, 80)) ?>...</p>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <strong style="color:var(--primary);">Rs. <?= number_format($class['price'], 2) ?></strong>
                        <?php if ($spots_left > 0): ?>
                            <button class="btn btn-primary btn-sm" onclick="openBookingModal(<?= $class['id'] ?>, '<?= htmlspecialchars(addslashes($class['name'])) ?>', '<?= $class['schedule_day'] ?>', '<?= date('H:i', strtotime($class['schedule_time'])) ?>')">Book Now</button>
                        <?php else: ?>
                            <span class="btn btn-sm" style="background:#e2e3e5;color:#6c757d;cursor:not-allowed;">Full</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
        </div>

        <!-- Booking Modal -->
        <div id="bookingModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:9000; align-items:center; justify-content:center;">
            <div style="background:white; border-radius:var(--radius); padding:36px; max-width:480px; width:90%; position:relative;">
                <button onclick="closeBookingModal()" style="position:absolute;top:16px;right:16px;background:none;border:none;font-size:1.4rem;cursor:pointer;color:var(--gray);">&times;</button>
                <h2 style="margin-bottom:6px;">Confirm Booking</h2>
                <p id="modalClassInfo" style="color:var(--gray); margin-bottom:24px; font-size:0.9rem;"></p>

                <form method="POST">
                    <input type="hidden" name="class_id" id="modalClassId">
                    <div class="form-group">
                        <label for="booking_date"><i class="fas fa-calendar"></i> Select Date</label>
                        <input type="date" name="booking_date" id="booking_date" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-group">
                        <label for="notes"><i class="fas fa-sticky-note"></i> Notes (optional)</label>
                        <textarea name="notes" id="notes" placeholder="Any special requirements or notes..."></textarea>
                    </div>
                    <div style="display:flex; gap:12px;">
                        <button type="submit" class="btn btn-primary" style="flex:1;">Confirm Booking</button>
                        <button type="button" onclick="closeBookingModal()" class="btn btn-outline" style="flex:1;">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<script>
function openBookingModal(id, name, day, time) {
    document.getElementById('modalClassId').value = id;
    document.getElementById('modalClassInfo').textContent = name + ' — ' + day + ' at ' + time;
    const modal = document.getElementById('bookingModal');
    modal.style.display = 'flex';
}
function closeBookingModal() {
    document.getElementById('bookingModal').style.display = 'none';
}
window.addEventListener('click', e => {
    if (e.target === document.getElementById('bookingModal')) closeBookingModal();
});
</script>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>

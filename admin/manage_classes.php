<?php
$pageTitle = "Manage Classes";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireAdmin();

$errors = [];
$editing = null;

// Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    mysqli_query($conn, "UPDATE classes SET is_active=0 WHERE id=" . (int)$_GET['delete']);
    setFlash('success', 'Class deactivated.'); header("Location: " . SITE_URL . "/admin/manage_classes.php"); exit();
}

// Edit load
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM classes WHERE id=" . (int)$_GET['edit']));
}

// Save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = (int)($_POST['id'] ?? 0);
    $name        = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $category    = sanitize($_POST['category'] ?? '');
    $trainer_id  = (int)($_POST['trainer_id'] ?? 0);
    $schedule_day  = sanitize($_POST['schedule_day'] ?? '');
    $schedule_time = sanitize($_POST['schedule_time'] ?? '');
    $duration    = (int)($_POST['duration_minutes'] ?? 60);
    $max_cap     = (int)($_POST['max_capacity'] ?? 20);
    $price       = (float)($_POST['price'] ?? 0);

    if (empty($name))          $errors[] = "Class name is required.";
    if (empty($category))      $errors[] = "Category is required.";
    if (empty($schedule_day))  $errors[] = "Schedule day is required.";
    if (empty($schedule_time)) $errors[] = "Schedule time is required.";

    if (empty($errors)) {
        if ($id) {
            $stmt = mysqli_prepare($conn, "UPDATE classes SET name=?,description=?,category=?,trainer_id=?,schedule_day=?,schedule_time=?,duration_minutes=?,max_capacity=?,price=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssissiidi", $name,$description,$category,$trainer_id,$schedule_day,$schedule_time,$duration,$max_cap,$price,$id);
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO classes (name,description,category,trainer_id,schedule_day,schedule_time,duration_minutes,max_capacity,price) VALUES (?,?,?,?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt, "sssissiid", $name,$description,$category,$trainer_id,$schedule_day,$schedule_time,$duration,$max_cap,$price);
        }
        if (mysqli_stmt_execute($stmt)) {
            setFlash('success', $id ? 'Class updated.' : 'Class added.');
            header("Location: " . SITE_URL . "/admin/manage_classes.php"); exit();
        } else { $errors[] = "Save failed."; }
    }
}

$classes  = mysqli_query($conn, "SELECT c.*, t.name as trainer_name FROM classes c LEFT JOIN trainers t ON c.trainer_id=t.id WHERE c.is_active=1 ORDER BY c.schedule_day, c.schedule_time");
$trainers = mysqli_query($conn, "SELECT id, name FROM trainers WHERE is_active=1");
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
$categories = ['cardio','strength','yoga','pilates','zumba','crossfit','other'];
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
            <a href="<?= SITE_URL ?>/admin/manage_classes.php" class="active"><i class="fas fa-dumbbell"></i> Classes</a>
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
        <div class="dashboard-header"><h1>Manage Classes</h1><p>Add, edit or deactivate fitness classes.</p></div>

        <div style="display:grid; grid-template-columns:1fr 380px; gap:28px; align-items:start;">
            <!-- Table -->
            <div class="table-container">
                <table>
                    <thead><tr><th>Class</th><th>Category</th><th>Trainer</th><th>Schedule</th><th>Capacity</th><th>Price</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php while ($c = mysqli_fetch_assoc($classes)): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                            <td><span class="badge badge-info"><?= ucfirst($c['category']) ?></span></td>
                            <td><?= htmlspecialchars($c['trainer_name'] ?? '—') ?></td>
                            <td><?= $c['schedule_day'] ?> <?= date('H:i', strtotime($c['schedule_time'])) ?></td>
                            <td><?= $c['current_enrolled'] ?>/<?= $c['max_capacity'] ?></td>
                            <td>Rs. <?= number_format($c['price'],0) ?></td>
                            <td style="display:flex; gap:6px;">
                                <a href="?edit=<?= $c['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                                <a href="?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Deactivate this class?">Remove</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Form -->
            <div class="table-container" style="padding:24px;">
                <h3 style="margin-bottom:20px;"><?= $editing ? 'Edit Class' : 'Add New Class' ?></h3>
                <?php if (!empty($errors)): ?><div class="alert alert-error"><?php foreach($errors as $e): ?><p><?=$e?></p><?php endforeach; ?></div><?php endif; ?>
                <form method="POST">
                    <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>
                    <div class="form-group">
                        <label>Class Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($editing['name'] ?? $_POST['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" required>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?=$cat?>" <?= ($editing['category']??'') === $cat ? 'selected' : '' ?>><?= ucfirst($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Trainer</label>
                        <select name="trainer_id">
                            <option value="">— Select Trainer —</option>
                            <?php mysqli_data_seek($trainers, 0); while ($t = mysqli_fetch_assoc($trainers)): ?>
                            <option value="<?=$t['id']?>" <?= ($editing['trainer_id']??0) == $t['id'] ? 'selected' : '' ?>><?= htmlspecialchars($t['name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-cols">
                        <div class="form-group">
                            <label>Day</label>
                            <select name="schedule_day" required>
                                <?php foreach ($days as $d): ?>
                                <option value="<?=$d?>" <?= ($editing['schedule_day']??'') === $d ? 'selected' : '' ?>><?=$d?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Time</label>
                            <input type="time" name="schedule_time" value="<?= $editing['schedule_time'] ?? '' ?>" required>
                        </div>
                    </div>
                    <div class="form-cols">
                        <div class="form-group">
                            <label>Duration (min)</label>
                            <input type="number" name="duration_minutes" value="<?= $editing['duration_minutes'] ?? 60 ?>" min="15" max="180">
                        </div>
                        <div class="form-group">
                            <label>Max Capacity</label>
                            <input type="number" name="max_capacity" value="<?= $editing['max_capacity'] ?? 20 ?>" min="1">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Price (Rs.)</label>
                        <input type="number" name="price" step="0.01" value="<?= $editing['price'] ?? 0 ?>">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description"><?= htmlspecialchars($editing['description'] ?? '') ?></textarea>
                    </div>
                    <div style="display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary" style="flex:1;"><?= $editing ? 'Update' : 'Add Class' ?></button>
                        <?php if ($editing): ?><a href="?" class="btn btn-outline">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
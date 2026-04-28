<?php
$pageTitle = "Manage Trainers";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireAdmin();

$errors = [];
$editing = null;

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    mysqli_query($conn, "UPDATE trainers SET is_active=0 WHERE id=" . (int)$_GET['delete']);
    setFlash('success', 'Trainer removed.'); header("Location: " . SITE_URL . "/admin/manage_trainers.php"); exit();
}
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM trainers WHERE id=" . (int)$_GET['edit']));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id         = (int)($_POST['id'] ?? 0);
    $name       = sanitize($_POST['name'] ?? '');
    $specialty  = sanitize($_POST['specialty'] ?? '');
    $bio        = sanitize($_POST['bio'] ?? '');
    $exp        = (int)($_POST['experience_years'] ?? 0);
    $price      = (float)($_POST['price_per_session'] ?? 0);
    $email      = sanitize($_POST['email'] ?? '');
    $phone      = sanitize($_POST['phone'] ?? '');

    if (empty($name))     $errors[] = "Name is required.";
    if (empty($specialty)) $errors[] = "Specialty is required.";

    if (empty($errors)) {
        if ($id) {
            $stmt = mysqli_prepare($conn, "UPDATE trainers SET name=?,specialty=?,bio=?,experience_years=?,price_per_session=?,email=?,phone=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssiidsi", $name,$specialty,$bio,$exp,$price,$email,$phone,$id);
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO trainers (name,specialty,bio,experience_years,price_per_session,email,phone) VALUES (?,?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt, "sssidss", $name,$specialty,$bio,$exp,$price,$email,$phone);
        }
        if (mysqli_stmt_execute($stmt)) {
            setFlash('success', $id ? 'Trainer updated.' : 'Trainer added.');
            header("Location: " . SITE_URL . "/admin/manage_trainers.php"); exit();
        } else { $errors[] = "Save failed."; }
    }
}
$trainers = mysqli_query($conn, "SELECT * FROM trainers WHERE is_active=1 ORDER BY name");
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
            <a href="<?= SITE_URL ?>/admin/manage_trainers.php" class="active"><i class="fas fa-user-tie"></i> Trainers</a>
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
        <div class="dashboard-header"><h1>Manage Trainers</h1><p>Add and manage certified trainers.</p></div>
        <div style="display:grid; grid-template-columns:1fr 380px; gap:28px; align-items:start;">
            <div class="table-container">
                <table>
                    <thead><tr><th>Trainer</th><th>Specialty</th><th>Experience</th><th>Rate/Session</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php while ($t = mysqli_fetch_assoc($trainers)): ?>
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div style="width:36px; height:36px; border-radius:50%; background:var(--primary); display:flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:0.85rem;"><?= strtoupper(substr($t['name'],0,1)) ?></div>
                                    <div><strong><?= htmlspecialchars($t['name']) ?></strong><br><small style="color:var(--gray);"><?= htmlspecialchars($t['email'] ?? '') ?></small></div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($t['specialty']) ?></td>
                            <td><?= $t['experience_years'] ?> yrs</td>
                            <td>Rs. <?= number_format($t['price_per_session'],0) ?></td>
                            <td style="display:flex; gap:6px;">
                                <a href="?edit=<?=$t['id']?>" class="btn btn-secondary btn-sm">Edit</a>
                                <a href="?delete=<?=$t['id']?>" class="btn btn-danger btn-sm" data-confirm="Remove this trainer?">Remove</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-container" style="padding:24px;">
                <h3 style="margin-bottom:20px;"><?= $editing ? 'Edit Trainer' : 'Add Trainer' ?></h3>
                <?php if (!empty($errors)): ?><div class="alert alert-error"><?php foreach($errors as $e): ?><p><?=$e?></p><?php endforeach; ?></div><?php endif; ?>
                <form method="POST">
                    <?php if ($editing): ?><input type="hidden" name="id" value="<?=$editing['id']?>"><?php endif; ?>
                    <div class="form-group"><label>Full Name</label><input type="text" name="name" value="<?= htmlspecialchars($editing['name'] ?? '') ?>" required></div>
                    <div class="form-group"><label>Specialty</label><input type="text" name="specialty" value="<?= htmlspecialchars($editing['specialty'] ?? '') ?>" placeholder="e.g. Yoga & Mindfulness" required></div>
                    <div class="form-cols">
                        <div class="form-group"><label>Experience (years)</label><input type="number" name="experience_years" value="<?= $editing['experience_years'] ?? 1 ?>" min="0"></div>
                        <div class="form-group"><label>Rate/Session (Rs.)</label><input type="number" name="price_per_session" step="0.01" value="<?= $editing['price_per_session'] ?? 0 ?>"></div>
                    </div>
                    <div class="form-cols">
                        <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($editing['email'] ?? '') ?>"></div>
                        <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($editing['phone'] ?? '') ?>"></div>
                    </div>
                    <div class="form-group"><label>Bio</label><textarea name="bio"><?= htmlspecialchars($editing['bio'] ?? '') ?></textarea></div>
                    <div style="display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary" style="flex:1;"><?= $editing ? 'Update' : 'Add Trainer' ?></button>
                        <?php if ($editing): ?><a href="?" class="btn btn-outline">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
<?php
$pageTitle = "Manage Memberships";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireAdmin();

$errors = []; $editing = null;

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    mysqli_query($conn, "UPDATE memberships SET is_active=0 WHERE id=" . (int)$_GET['delete']);
    setFlash('success','Plan removed.'); header("Location: " . SITE_URL . "/admin/manage_memberships.php"); exit();
}
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM memberships WHERE id=" . (int)$_GET['edit']));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id         = (int)($_POST['id'] ?? 0);
    $name       = sanitize($_POST['name'] ?? '');
    $description= sanitize($_POST['description'] ?? '');
    $price      = (float)($_POST['price'] ?? 0);
    $duration   = (int)($_POST['duration_months'] ?? 1);
    $features   = sanitize($_POST['features'] ?? '');
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;

    if (empty($name)) $errors[] = "Plan name is required.";
    if ($price <= 0)  $errors[] = "Price must be greater than 0.";

    if (empty($errors)) {
        if ($id) {
            // Un-popular others if marking popular
            if ($is_popular) mysqli_query($conn, "UPDATE memberships SET is_popular=0");
            $stmt = mysqli_prepare($conn, "UPDATE memberships SET name=?,description=?,price=?,duration_months=?,features=?,is_popular=? WHERE id=?");
            mysqli_stmt_bind_param($stmt,"ssdisii",$name,$description,$price,$duration,$features,$is_popular,$id);
        } else {
            if ($is_popular) mysqli_query($conn, "UPDATE memberships SET is_popular=0");
            $stmt = mysqli_prepare($conn, "INSERT INTO memberships (name,description,price,duration_months,features,is_popular) VALUES (?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt,"ssdisi",$name,$description,$price,$duration,$features,$is_popular);
        }
        if (mysqli_stmt_execute($stmt)) { setFlash('success', $id?'Plan updated.':'Plan added.'); header("Location: " . SITE_URL . "/admin/manage_memberships.php"); exit(); }
        else $errors[] = "Save failed.";
    }
}
$memberships = mysqli_query($conn, "SELECT * FROM memberships WHERE is_active=1 ORDER BY price ASC");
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
            <a href="<?= SITE_URL ?>/admin/manage_memberships.php" class="active"><i class="fas fa-crown"></i> Memberships</a>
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
        <div class="dashboard-header"><h1>Membership Plans</h1><p>Manage pricing and features.</p></div>
        <div style="display:grid; grid-template-columns:1fr 380px; gap:28px; align-items:start;">
            <div class="table-container">
                <table>
                    <thead><tr><th>Plan</th><th>Price</th><th>Duration</th><th>Popular</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php while ($m = mysqli_fetch_assoc($memberships)): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($m['name']) ?></strong><br><small style="color:var(--gray);"><?= htmlspecialchars(substr($m['description'],0,50)) ?></small></td>
                            <td>Rs. <?= number_format($m['price'],0) ?></td>
                            <td><?= $m['duration_months'] ?> month(s)</td>
                            <td><?= $m['is_popular'] ? '<span class="badge badge-success">Yes</span>' : '—' ?></td>
                            <td style="display:flex; gap:6px;">
                                <a href="?edit=<?=$m['id']?>" class="btn btn-secondary btn-sm">Edit</a>
                                <a href="?delete=<?=$m['id']?>" class="btn btn-danger btn-sm" data-confirm="Remove this plan?">Remove</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-container" style="padding:24px;">
                <h3 style="margin-bottom:20px;"><?= $editing ? 'Edit Plan' : 'Add Plan' ?></h3>
                <?php if (!empty($errors)): ?><div class="alert alert-error"><?php foreach($errors as $e): ?><p><?=$e?></p><?php endforeach; ?></div><?php endif; ?>
                <form method="POST">
                    <?php if ($editing): ?><input type="hidden" name="id" value="<?=$editing['id']?>"><?php endif; ?>
                    <div class="form-group"><label>Plan Name</label><input type="text" name="name" value="<?= htmlspecialchars($editing['name'] ?? '') ?>" required></div>
                    <div class="form-cols">
                        <div class="form-group"><label>Price (Rs.)</label><input type="number" name="price" step="0.01" value="<?= $editing['price'] ?? '' ?>" required></div>
                        <div class="form-group"><label>Duration (months)</label><input type="number" name="duration_months" value="<?= $editing['duration_months'] ?? 1 ?>" min="1"></div>
                    </div>
                    <div class="form-group"><label>Features <small style="color:var(--gray);">(comma-separated)</small></label><textarea name="features" placeholder="Feature 1,Feature 2,Feature 3"><?= htmlspecialchars($editing['features'] ?? '') ?></textarea></div>
                    <div class="form-group"><label>Description</label><input type="text" name="description" value="<?= htmlspecialchars($editing['description'] ?? '') ?>"></div>
                    <div class="form-group">
                        <label class="checkbox-label"><input type="checkbox" name="is_popular" <?= ($editing['is_popular'] ?? 0) ? 'checked' : '' ?>> Mark as Most Popular</label>
                    </div>
                    <div style="display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary" style="flex:1;"><?= $editing ? 'Update' : 'Add Plan' ?></button>
                        <?php if ($editing): ?><a href="?" class="btn btn-outline">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
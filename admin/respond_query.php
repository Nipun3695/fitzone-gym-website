<?php
$pageTitle = "Manage Queries";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireAdmin();

// Handle reply
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query_id = (int)($_POST['query_id'] ?? 0);
    $reply    = sanitize($_POST['reply'] ?? '');
    $status   = sanitize($_POST['status'] ?? 'replied');

    if ($query_id && !empty($reply)) {
        $stmt = mysqli_prepare($conn, "UPDATE queries SET admin_reply=?, status=?, replied_at=NOW() WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssi", $reply, $status, $query_id);
        if (mysqli_stmt_execute($stmt)) {
            setFlash('success', 'Reply sent successfully.');
        } else {
            setFlash('error', 'Failed to send reply.');
        }
    }
    header("Location: " . SITE_URL . "/admin/respond_query.php"); exit();
}

$filter = sanitize($_GET['status'] ?? '');
$sql = "SELECT q.*, u.full_name, u.email FROM queries q JOIN users u ON q.user_id=u.id";
if ($filter) $sql .= " WHERE q.status='$filter'";
$sql .= " ORDER BY q.created_at DESC";
$queries = mysqli_query($conn, $sql);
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
            <a href="<?= SITE_URL ?>/admin/view_appointments.php"><i class="fas fa-calendar"></i> Appointments</a>
            <a href="<?= SITE_URL ?>/admin/respond_query.php" class="active"><i class="fas fa-comments"></i> Queries</a>
            <a href="<?= SITE_URL ?>/admin/reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
            <span class="sidebar-section">Account</span>
            <a href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dashboard-main">
        <div class="dashboard-header"><h1>Customer Queries</h1><p>Review and respond to member queries.</p></div>

        <!-- Filter -->
        <div style="display:flex; gap:10px; margin-bottom:24px; flex-wrap:wrap;">
            <?php foreach([''=>'All','open'=>'Open','replied'=>'Replied','closed'=>'Closed'] as $val=>$label): ?>
            <a href="?status=<?=$val?>" class="btn <?=$filter===$val?'btn-primary':'btn-outline'?> btn-sm"><?=$label?></a>
            <?php endforeach; ?>
        </div>

        <div style="display:flex; flex-direction:column; gap:16px;">
        <?php if (mysqli_num_rows($queries) === 0): ?>
            <div style="text-align:center; padding:60px; background:white; border-radius:var(--radius); box-shadow:var(--shadow); color:var(--gray);">
                <i class="fas fa-check-circle" style="font-size:3rem; color:#28a745; display:block; margin-bottom:12px;"></i>
                No queries found.
            </div>
        <?php else: while ($q = mysqli_fetch_assoc($queries)): ?>
            <div class="card" style="padding:0; overflow:hidden;">
                <div style="padding:18px 24px; background:var(--light-gray); display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
                    <div>
                        <strong><?= htmlspecialchars($q['full_name']) ?></strong>
                        <span style="color:var(--gray); font-size:0.85rem;"> · <?= htmlspecialchars($q['email']) ?></span><br>
                        <span style="font-size:0.85rem; color:var(--gray);"><?= date('M d, Y H:i', strtotime($q['created_at'])) ?></span>
                    </div>
                    <span class="badge badge-<?= $q['status']==='replied'?'success':($q['status']==='closed'?'secondary':'warning') ?>"><?= ucfirst($q['status']) ?></span>
                </div>
                <div style="padding:20px 24px;">
                    <h4 style="margin-bottom:10px;"><?= htmlspecialchars($q['subject']) ?></h4>
                    <p style="color:var(--gray); font-size:0.93rem; margin-bottom:20px;"><?= nl2br(htmlspecialchars($q['message'])) ?></p>

                    <?php if ($q['admin_reply']): ?>
                    <div style="background:rgba(40,167,69,0.05); border-left:4px solid #28a745; padding:14px 18px; border-radius:0 8px 8px 0; margin-bottom:20px;">
                        <strong style="color:#28a745; font-size:0.85rem;">Your previous reply (<?= date('M d, Y', strtotime($q['replied_at'])) ?>):</strong>
                        <p style="margin-top:8px; font-size:0.92rem;"><?= nl2br(htmlspecialchars($q['admin_reply'])) ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Reply Form -->
                    <form method="POST">
                        <input type="hidden" name="query_id" value="<?= $q['id'] ?>">
                        <div class="form-group" style="margin-bottom:12px;">
                            <textarea name="reply" placeholder="Type your reply here..." style="min-height:100px;"><?= htmlspecialchars($q['admin_reply'] ?? '') ?></textarea>
                        </div>
                        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                            <select name="status" style="padding:8px 14px; border:2px solid var(--border); border-radius:8px; font-size:0.9rem;">
                                <option value="replied" <?=$q['status']==='replied'?'selected':''?>>Mark as Replied</option>
                                <option value="closed" <?=$q['status']==='closed'?'selected':''?>>Mark as Closed</option>
                                <option value="open" <?=$q['status']==='open'?'selected':''?>>Keep Open</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-reply"></i> Send Reply</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endwhile; endif; ?>
        </div>
    </main>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
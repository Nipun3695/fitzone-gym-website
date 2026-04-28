<?php
$pageTitle = "Manage Blog";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireAdmin();

$errors = []; $editing = null;

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM blog_posts WHERE id=" . (int)$_GET['delete']);
    setFlash('success','Post deleted.'); header("Location: " . SITE_URL . "/admin/manage_blog.php"); exit();
}
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM blog_posts WHERE id=" . (int)$_GET['edit']));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id         = (int)($_POST['id'] ?? 0);
    $title      = sanitize($_POST['title'] ?? '');
    $content    = sanitize($_POST['content'] ?? '');
    $category   = sanitize($_POST['category'] ?? '');
    $published  = isset($_POST['is_published']) ? 1 : 0;
    $author_id  = $_SESSION['user_id'];

    if (empty($title))   $errors[] = "Title is required.";
    if (empty($content)) $errors[] = "Content is required.";
    if (empty($category)) $errors[] = "Category is required.";

    if (empty($errors)) {
        if ($id) {
            $stmt = mysqli_prepare($conn, "UPDATE blog_posts SET title=?,content=?,category=?,is_published=? WHERE id=?");
            mysqli_stmt_bind_param($stmt,"sssii",$title,$content,$category,$published,$id);
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO blog_posts (title,content,category,author_id,is_published) VALUES (?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt,"sssii",$title,$content,$category,$author_id,$published);
        }
        if (mysqli_stmt_execute($stmt)) { setFlash('success',$id?'Post updated.':'Post published.'); header("Location: " . SITE_URL . "/admin/manage_blog.php"); exit(); }
        else $errors[] = "Save failed.";
    }
}
$posts = mysqli_query($conn, "SELECT b.*, u.full_name as author FROM blog_posts b JOIN users u ON b.author_id=u.id ORDER BY b.created_at DESC");
$categories = ['workout','nutrition','recipe','success_story','tips'];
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
            <a href="<?= SITE_URL ?>/admin/manage_blog.php" class="active"><i class="fas fa-blog"></i> Blog Posts</a>
            <span class="sidebar-section">Operations</span>
            <a href="<?= SITE_URL ?>/admin/view_appointments.php"><i class="fas fa-calendar"></i> Appointments</a>
            <a href="<?= SITE_URL ?>/admin/respond_query.php"><i class="fas fa-comments"></i> Queries</a>
            <a href="<?= SITE_URL ?>/admin/reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
            <span class="sidebar-section">Account</span>
            <a href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>
    <main class="dashboard-main">
        <div class="dashboard-header"><h1>Blog Posts</h1><p>Create and manage blog content.</p></div>
        <div style="display:grid; grid-template-columns:1fr 400px; gap:28px; align-items:start;">
            <div class="table-container">
                <table>
                    <thead><tr><th>Title</th><th>Category</th><th>Author</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php while ($p = mysqli_fetch_assoc($posts)): ?>
                        <tr>
                            <td style="max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?= htmlspecialchars($p['title']) ?></td>
                            <td><span class="badge badge-info"><?= ucfirst(str_replace('_',' ',$p['category'])) ?></span></td>
                            <td><?= htmlspecialchars($p['author']) ?></td>
                            <td><?= $p['is_published'] ? '<span class="badge badge-success">Published</span>' : '<span class="badge badge-warning">Draft</span>' ?></td>
                            <td><?= date('M d, Y', strtotime($p['created_at'])) ?></td>
                            <td style="display:flex; gap:6px;">
                                <a href="?edit=<?=$p['id']?>" class="btn btn-secondary btn-sm">Edit</a>
                                <a href="?delete=<?=$p['id']?>" class="btn btn-danger btn-sm" data-confirm="Delete this post?">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-container" style="padding:24px;">
                <h3 style="margin-bottom:20px;"><?= $editing ? 'Edit Post' : 'New Post' ?></h3>
                <?php if (!empty($errors)): ?><div class="alert alert-error"><?php foreach($errors as $e): ?><p><?=$e?></p><?php endforeach; ?></div><?php endif; ?>
                <form method="POST">
                    <?php if ($editing): ?><input type="hidden" name="id" value="<?=$editing['id']?>"><?php endif; ?>
                    <div class="form-group"><label>Title</label><input type="text" name="title" value="<?= htmlspecialchars($editing['title'] ?? '') ?>" required></div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" required>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?=$cat?>" <?= ($editing['category']??'') === $cat ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',$cat)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group"><label>Content</label><textarea name="content" style="min-height:200px;"><?= htmlspecialchars($editing['content'] ?? '') ?></textarea></div>
                    <div class="form-group"><label class="checkbox-label"><input type="checkbox" name="is_published" <?= ($editing['is_published'] ?? 1) ? 'checked' : '' ?>> Publish immediately</label></div>
                    <div style="display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary" style="flex:1;"><?= $editing ? 'Update Post' : 'Publish Post' ?></button>
                        <?php if ($editing): ?><a href="?" class="btn btn-outline">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
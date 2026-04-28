<?php
$pageTitle = "Search";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';

$q = sanitize($_GET['q'] ?? '');
$classes = $trainers = $blogs = [];

if (!empty($q)) {
    $like = "%$q%";
    $classes_q = mysqli_prepare($conn, "SELECT c.*, t.name as trainer_name FROM classes c LEFT JOIN trainers t ON c.trainer_id=t.id WHERE c.is_active=1 AND (c.name LIKE ? OR c.description LIKE ? OR c.category LIKE ?)");
    mysqli_stmt_bind_param($classes_q,"sss",$like,$like,$like);
    mysqli_stmt_execute($classes_q);
    $classes_result = mysqli_stmt_get_result($classes_q);

    $trainers_q = mysqli_prepare($conn, "SELECT * FROM trainers WHERE is_active=1 AND (name LIKE ? OR specialty LIKE ? OR bio LIKE ?)");
    mysqli_stmt_bind_param($trainers_q,"sss",$like,$like,$like);
    mysqli_stmt_execute($trainers_q);
    $trainers_result = mysqli_stmt_get_result($trainers_q);

    $blogs_q = mysqli_prepare($conn, "SELECT b.*, u.full_name as author FROM blog_posts b JOIN users u ON b.author_id=u.id WHERE b.is_published=1 AND (b.title LIKE ? OR b.content LIKE ?)");
    mysqli_stmt_bind_param($blogs_q,"ss",$like,$like);
    mysqli_stmt_execute($blogs_q);
    $blogs_result = mysqli_stmt_get_result($blogs_q);

    while ($r = mysqli_fetch_assoc($classes_result)) $classes[] = $r;
    while ($r = mysqli_fetch_assoc($trainers_result)) $trainers[] = $r;
    while ($r = mysqli_fetch_assoc($blogs_result)) $blogs[] = $r;
}
$total = count($classes) + count($trainers) + count($blogs);
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="page-banner">
    <div class="container">
        <h1>Search FitZone</h1>
        <p>Find classes, trainers, and fitness tips.</p>
        <div style="margin-top:24px;">
            <form method="GET" class="search-bar" style="max-width:600px; margin:0 auto;">
                <input type="text" name="q" placeholder="Search classes, trainers, blog posts..." value="<?= htmlspecialchars($q) ?>">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>
</div>

<section class="section section-gray">
    <div class="container">
        <?php if (!empty($q)): ?>
            <p style="margin-bottom:32px; color:var(--gray);">
                Found <strong><?= $total ?></strong> result(s) for "<strong><?= htmlspecialchars($q) ?></strong>"
            </p>

            <?php if (!empty($classes)): ?>
            <h2 style="margin-bottom:20px;"><i class="fas fa-dumbbell" style="color:var(--primary);"></i> Classes (<?= count($classes) ?>)</h2>
            <div class="grid-3" style="margin-bottom:40px;">
                <?php foreach ($classes as $c): ?>
                <div class="card">
                    <div style="background:linear-gradient(135deg,var(--secondary),var(--dark)); height:120px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-dumbbell" style="font-size:2.5rem; color:var(--primary); opacity:0.6;"></i>
                    </div>
                    <div class="card-body">
                        <span class="badge badge-info" style="margin-bottom:8px;"><?= ucfirst($c['category']) ?></span>
                        <h4><?= htmlspecialchars($c['name']) ?></h4>
                        <p style="color:var(--gray); font-size:0.88rem;"><?= $c['schedule_day'] ?> at <?= date('H:i', strtotime($c['schedule_time'])) ?> · <?= $c['duration_minutes'] ?> min</p>
                        <a href="<?= SITE_URL ?>/pages/classes.php?cat=<?=$c['category']?>" class="btn btn-outline btn-sm" style="margin-top:10px;">View Class</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($trainers)): ?>
            <h2 style="margin-bottom:20px;"><i class="fas fa-user-tie" style="color:var(--primary);"></i> Trainers (<?= count($trainers) ?>)</h2>
            <div class="grid-4" style="margin-bottom:40px;">
                <?php foreach ($trainers as $t): ?>
                <div class="card" style="padding:24px; text-align:center;">
                    <div style="width:70px; height:70px; border-radius:50%; background:var(--primary); display:flex; align-items:center; justify-content:center; margin:0 auto 12px; font-size:1.5rem; color:white; font-weight:700;"><?= strtoupper(substr($t['name'],0,1)) ?></div>
                    <h4><?= htmlspecialchars($t['name']) ?></h4>
                    <p style="color:var(--primary); font-size:0.85rem;"><?= htmlspecialchars($t['specialty']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($blogs)): ?>
            <h2 style="margin-bottom:20px;"><i class="fas fa-blog" style="color:var(--primary);"></i> Blog Posts (<?= count($blogs) ?>)</h2>
            <div class="grid-3">
                <?php foreach ($blogs as $p): ?>
                <div class="card">
                    <div class="card-body">
                        <span class="blog-category"><?= ucfirst(str_replace('_',' ',$p['category'])) ?></span>
                        <h4 style="margin:10px 0 8px;"><?= htmlspecialchars($p['title']) ?></h4>
                        <p class="card-text"><?= htmlspecialchars(substr($p['content'],0,100)) ?>...</p>
                        <a href="<?= SITE_URL ?>/pages/blog_post.php?id=<?=$p['id']?>" class="btn btn-outline btn-sm">Read More</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ($total === 0): ?>
            <div style="text-align:center; padding:60px; background:white; border-radius:var(--radius); box-shadow:var(--shadow);">
                <i class="fas fa-search" style="font-size:3rem; color:var(--border); display:block; margin-bottom:16px;"></i>
                <h3 style="color:var(--gray);">No results found for "<?= htmlspecialchars($q) ?>"</h3>
                <p style="color:var(--gray);">Try different keywords or browse our classes and blog.</p>
            </div>
            <?php endif; ?>

        <?php else: ?>
        <div style="text-align:center; padding:60px;">
            <i class="fas fa-search" style="font-size:4rem; color:var(--border); display:block; margin-bottom:20px;"></i>
            <h3>Search FitZone</h3>
            <p style="color:var(--gray);">Enter keywords above to search classes, trainers and blog posts.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
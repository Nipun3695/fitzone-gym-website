<?php
$pageTitle = "Blog";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';

$filter = sanitize($_GET['cat'] ?? '');
$sql = "SELECT b.*, u.full_name as author FROM blog_posts b JOIN users u ON b.author_id=u.id WHERE b.is_published=1";
if ($filter) $sql .= " AND b.category='$filter'";
$sql .= " ORDER BY b.created_at DESC";
$posts = mysqli_query($conn, $sql);
$categories = ['workout','nutrition','recipe','success_story','tips'];
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="page-banner">
    <div class="container">
        <h1>FitZone Blog</h1>
        <p>Workout tips, healthy recipes, meal plans, and success stories.</p>
        <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a> › Blog</div>
    </div>
</div>

<section class="section section-gray">
    <div class="container">
        <div style="display:flex; gap:10px; flex-wrap:wrap; justify-content:center; margin-bottom:40px;">
            <a href="?" class="btn <?= !$filter ? 'btn-primary' : 'btn-outline' ?>">All Posts</a>
            <?php foreach ($categories as $cat): ?>
            <a href="?cat=<?=$cat?>" class="btn <?= $filter===$cat ? 'btn-primary' : 'btn-outline' ?>"><?= ucfirst(str_replace('_',' ',$cat)) ?></a>
            <?php endforeach; ?>
        </div>
        <div class="grid-3">
        <?php while ($p = mysqli_fetch_assoc($posts)): ?>
            <div class="card">
                <div style="background:#10131a; height:180px; overflow:hidden; position:relative;">
                    <?php 
                        $imgMap = ['workout'=>'workout.jpg', 'nutrition'=>'nutrition.jpg', 'success_story'=>'success.jpg'];
                        $blogImg = isset($imgMap[$p['category']]) ? $imgMap[$p['category']] : 'default.jpg';
                    ?>
                    <?php $icons = ['workout'=>'fa-running','nutrition'=>'fa-apple-alt','recipe'=>'fa-utensils','success_story'=>'fa-trophy','tips'=>'fa-lightbulb']; ?>
                    <i class="fas <?= $icons[$p['category']] ?? 'fa-blog' ?>" style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); font-size:3rem; color:var(--primary); opacity:0.2;"></i>
                    <img src="<?= SITE_URL ?>/assets/images/blog/<?= $blogImg ?>" onerror="this.style.display='none'" alt="<?= htmlspecialchars($p['category']) ?>" style="width:100%; height:100%; object-fit:cover; opacity:0.8; position:relative; z-index:1;">
                </div>
                <div class="card-body">
                    <div class="blog-meta">
                        <span class="blog-category"><?= ucfirst(str_replace('_',' ',$p['category'])) ?></span>
                        <span><?= date('M d, Y', strtotime($p['created_at'])) ?></span>
                    </div>
                    <h3 class="card-title"><?= htmlspecialchars($p['title']) ?></h3>
                    <p class="card-text"><?= htmlspecialchars(substr($p['content'],0,110)) ?>...</p>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <small style="color:var(--gray);"><i class="fas fa-user"></i> <?= htmlspecialchars($p['author']) ?></small>
                        <a href="<?= SITE_URL ?>/pages/blog_post.php?id=<?=$p['id']?>" class="btn btn-outline btn-sm">Read More</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
        </div>
    </div>
</section>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
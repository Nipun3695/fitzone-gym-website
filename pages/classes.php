<?php
$pageTitle = "Classes";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';

$filter = sanitize($_GET['cat'] ?? '');
$sql = "SELECT c.*, t.name as trainer_name FROM classes c LEFT JOIN trainers t ON c.trainer_id=t.id WHERE c.is_active=1";
if ($filter) $sql .= " AND c.category='$filter'";
$sql .= " ORDER BY c.schedule_day, c.schedule_time";
$classes = mysqli_query($conn, $sql);
$categories = ['cardio','strength','yoga','pilates','zumba','crossfit','other'];
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="page-banner">
    <div class="container">
        <h1>Our Classes</h1>
        <p>Find the perfect workout for your fitness level and goals.</p>
        <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a> › Classes</div>
    </div>
</div>

<section class="section section-gray">
    <div class="container">
        <!-- Filter -->
        <div style="display:flex; gap:10px; flex-wrap:wrap; justify-content:center; margin-bottom:40px;">
            <a href="?" class="btn <?= !$filter ? 'btn-primary' : 'btn-outline' ?>">All Classes</a>
            <?php foreach ($categories as $cat): ?>
            <a href="?cat=<?=$cat?>" class="btn <?= $filter===$cat ? 'btn-primary' : 'btn-outline' ?>"><?= ucfirst($cat) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="grid-3">
        <?php while ($c = mysqli_fetch_assoc($classes)):
            $spots_left = $c['max_capacity'] - $c['current_enrolled'];
        ?>
            <div class="card class-card">
                <div style="position:relative; height:180px; overflow:hidden; display:flex; align-items:center; justify-content:center; background:#10131a;">
                    <?php 
                        $imgMap = ['cardio'=>'cardio.jpg', 'strength'=>'strength.jpg', 'yoga'=>'yoga.jpg', 'zumba'=>'zumba.jpg', 'crossfit'=>'crossfit.jpg'];
                        $imgFile = isset($imgMap[strtolower($c['category'])]) ? $imgMap[strtolower($c['category'])] : 'default.jpg';
                    ?>
                    <img src="<?= SITE_URL ?>/assets/images/classes/<?= $imgFile ?>" alt="<?= htmlspecialchars($c['category']) ?>" style="width:100%; height:100%; object-fit:cover; opacity:0.8;">
                    <span class="class-badge" style="position:absolute; bottom:12px; right:12px;"><?= ucfirst($c['category']) ?></span>
                </div>
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($c['name']) ?></h3>
                    <div class="class-meta">
                        <span><i class="fas fa-user"></i> <?= htmlspecialchars($c['trainer_name'] ?? 'TBA') ?></span>
                        <span><i class="fas fa-clock"></i> <?= $c['duration_minutes'] ?> min</span>
                    </div>
                    <div class="class-meta">
                        <span><i class="fas fa-calendar"></i> <?= $c['schedule_day'] ?></span>
                        <span><i class="fas fa-hourglass-start"></i> <?= date('H:i', strtotime($c['schedule_time'])) ?></span>
                    </div>
                    <p class="card-text"><?= htmlspecialchars($c['description']) ?></p>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:16px;">
                        <div>
                            <strong style="color:var(--primary); font-size:1.1rem;">Rs. <?= number_format($c['price'],0) ?></strong><br>
                            <small style="color:var(--gray);"><?= $spots_left ?>/<?= $c['max_capacity'] ?> spots left</small>
                        </div>
                        <?php if (isLoggedIn() && isCustomer()): ?>
                            <a href="<?= SITE_URL ?>/customer/book_class.php?id=<?=$c['id']?>" class="btn btn-primary btn-sm">Book Now</a>
                        <?php else: ?>
                            <a href="<?= SITE_URL ?>/auth/login.php" class="btn btn-outline btn-sm">Login to Book</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
        </div>
    </div>
</section>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
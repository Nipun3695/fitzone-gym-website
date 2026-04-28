<?php
$pageTitle = "Our Trainers";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
$trainers = mysqli_query($conn, "SELECT * FROM trainers WHERE is_active=1 ORDER BY name");
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="page-banner">
    <div class="container">
        <h1>Our Expert Trainers</h1>
        <p>Certified professionals dedicated to your fitness success.</p>
        <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a> › Trainers</div>
    </div>
</div>

<section class="section section-gray">
    <div class="container">
        <div class="grid-3">
        <?php while ($t = mysqli_fetch_assoc($trainers)): ?>
            <div class="card" style="padding:32px; text-align:center;">
                <div style="width:100px; height:100px; border-radius:50%; margin:0 auto 20px; border:4px solid rgba(230,57,70,0.2); overflow:hidden; background:#f0f2f5;">
                    <?php $imgName = 'trainer' . $t['id'] . '.jpg'; ?>
                    <img src="<?= SITE_URL ?>/assets/images/trainers/<?= $imgName ?>" onerror="this.src='<?= SITE_URL ?>/assets/images/trainers/trainer1.jpg'" alt="<?= htmlspecialchars($t['name']) ?>" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <h3><?= htmlspecialchars($t['name']) ?></h3>
                <p style="color:var(--primary); font-weight:600; margin-bottom:12px;"><?= htmlspecialchars($t['specialty']) ?></p>
                <p style="color:var(--gray); font-size:0.9rem; margin-bottom:20px;"><?= htmlspecialchars($t['bio']) ?></p>
                <div style="display:flex; justify-content:center; gap:20px; font-size:0.88rem; color:var(--gray); margin-bottom:20px;">
                    <span><i class="fas fa-star" style="color:var(--primary);"></i> <?= $t['experience_years'] ?> yrs exp</span>
                    <span><i class="fas fa-tag" style="color:var(--primary);"></i> Rs. <?= number_format($t['price_per_session'],0) ?>/session</span>
                </div>
                <?php if ($t['phone'] || $t['email']): ?>
                <div style="font-size:0.85rem; color:var(--gray); border-top:1px solid var(--border); padding-top:16px;">
                    <?php if ($t['email']): ?><p><i class="fas fa-envelope" style="color:var(--primary);"></i> <?= htmlspecialchars($t['email']) ?></p><?php endif; ?>
                    <?php if ($t['phone']): ?><p><i class="fas fa-phone" style="color:var(--primary);"></i> <?= htmlspecialchars($t['phone']) ?></p><?php endif; ?>
                </div>
                <?php endif; ?>
                <a href="<?= SITE_URL ?>/pages/contact.php" class="btn btn-outline btn-sm" style="margin-top:16px;">Book Session</a>
            </div>
        <?php endwhile; ?>
        </div>
    </div>
</section>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
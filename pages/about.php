<?php
$pageTitle = "About Us";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="page-banner">
    <div class="container">
        <h1>About FitZone</h1>
        <p>Kurunegala's premier fitness destination since 2019.</p>
        <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a> › About</div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="grid-2" style="gap:48px; align-items:center;">
            <div style="border-radius:var(--radius); height:380px; overflow:hidden;">
                <img src="<?= SITE_URL ?>/assets/images/about/about-gym.jpg"
                     onerror="this.src='<?= SITE_URL ?>/assets/images/banner/hero.jpg'"
                     alt="FitZone gym interior"
                     style="width:100%; height:100%; object-fit:cover;">
            </div>
            <div>
                <span class="badge" style="background:rgba(230,57,70,0.1); color:var(--primary); padding:6px 18px; border-radius:50px; font-size:0.8rem; font-weight:700; letter-spacing:1px; text-transform:uppercase; display:inline-block; margin-bottom:16px;">Our Story</span>
                <h2 style="font-size:2rem; font-weight:800; margin-bottom:16px;">More Than a Gym — A Community</h2>
                <p style="color:var(--gray); margin-bottom:16px; line-height:1.8;">FitZone Fitness Center was founded in 2019 with a simple mission: to make world-class fitness accessible to everyone in Kurunegala. We believe that fitness is not a destination — it's a lifelong journey.</p>
                <p style="color:var(--gray); margin-bottom:24px; line-height:1.8;">Our state-of-the-art facility features the latest equipment, certified trainers, and a welcoming community that supports you every step of the way — whether you're a complete beginner or a seasoned athlete.</p>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <?php
                    $vals = [
                        ['fas fa-bullseye','Our Mission','Empower every member to achieve their personal best through expert guidance and a supportive community.'],
                        ['fas fa-eye','Our Vision','To be Sri Lanka\'s most trusted fitness brand, transforming lives one workout at a time.'],
                    ];
                    foreach ($vals as $v): ?>
                    <div style="background:var(--light-gray); border-radius:10px; padding:18px;">
                        <i class="<?=$v[0]?>" style="color:var(--primary); font-size:1.3rem; margin-bottom:8px; display:block;"></i>
                        <h4 style="margin-bottom:6px;"><?=$v[1]?></h4>
                        <p style="color:var(--gray); font-size:0.88rem; line-height:1.6;"><?=$v[2]?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="section section-gray">
    <div class="container">
        <div class="section-header">
            <span class="badge">What We Stand For</span>
            <h2>Our Core Values</h2>
        </div>
        <div class="grid-4">
        <?php
        $values = [
            ['fas fa-heart','Passion','We are passionate about fitness and wellness in everything we do.'],
            ['fas fa-handshake','Community','We build a supportive, inclusive community where everyone belongs.'],
            ['fas fa-medal','Excellence','We hold ourselves to the highest standards in facilities and service.'],
            ['fas fa-shield-alt','Integrity','We are honest, transparent and always put our members first.'],
        ];
        foreach ($values as $v): ?>
            <div class="card" style="padding:28px; text-align:center;">
                <div style="width:64px; height:64px; background:rgba(230,57,70,0.1); border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:1.6rem; color:var(--primary);">
                    <i class="<?=$v[0]?>"></i>
                </div>
                <h4 style="font-weight:700; margin-bottom:8px;"><?=$v[1]?></h4>
                <p style="color:var(--gray); font-size:0.9rem;"><?=$v[2]?></p>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background:var(--primary); padding:60px 0; text-align:center; color:white;">
    <div class="container">
        <h2 style="font-size:2rem; font-weight:800; margin-bottom:12px;">Ready to Join the FitZone Family?</h2>
        <p style="opacity:0.9; margin-bottom:28px;">Start your transformation today with a free first-day visit.</p>
        <a href="<?= SITE_URL ?>/auth/register.php" class="btn" style="background:white; color:var(--primary); font-weight:700;">Get Started Free</a>
    </div>
</section>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>

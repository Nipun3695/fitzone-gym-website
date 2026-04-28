<?php
$pageTitle = "Membership Plans";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
$plans = mysqli_query($conn, "SELECT * FROM memberships WHERE is_active=1 ORDER BY price ASC");
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="page-banner">
    <div class="container">
        <h1>Membership Plans</h1>
        <p>Choose the plan that fits your goals and budget. No hidden fees.</p>
        <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a> › Membership</div>
    </div>
</div>

<section class="section section-gray">
    <div class="container">
        <div class="grid-3" style="align-items:start;">
        <?php while ($m = mysqli_fetch_assoc($plans)): ?>
            <div class="card membership-card <?= $m['is_popular'] ? 'popular' : '' ?>" style="padding:36px 28px;">
                <?php if ($m['is_popular']): ?><span class="popular-badge">⭐ Most Popular</span><?php endif; ?>
                <h3 style="font-size:1.4rem; font-weight:800;"><?= htmlspecialchars($m['name']) ?></h3>
                <p style="color:var(--gray); font-size:0.9rem; margin-top:8px;"><?= htmlspecialchars($m['description']) ?></p>
                <div class="membership-price">Rs. <?= number_format($m['price'],0) ?><span>/<?= $m['duration_months'] == 1 ? 'month' : $m['duration_months'].' months' ?></span></div>
                <ul class="membership-features">
                    <?php foreach (explode(',', $m['features']) as $f): ?>
                    <li><?= trim(htmlspecialchars($f)) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php if (isLoggedIn() && isCustomer()): ?>
                    <a href="<?= SITE_URL ?>/customer/dashboard.php" class="btn btn-primary btn-full">Get Started</a>
                <?php else: ?>
                    <a href="<?= SITE_URL ?>/auth/register.php" class="btn btn-primary btn-full">Get Started</a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
        </div>

        <!-- FAQ -->
        <div style="max-width:700px; margin:60px auto 0;">
            <h2 style="text-align:center; margin-bottom:32px;">Frequently Asked Questions</h2>
            <?php
            $faqs = [
                ['Can I cancel my membership?','Yes, you can cancel your membership at any time by contacting our admin team. There are no cancellation fees.'],
                ['Are there joining fees?','No! We do not charge any joining or hidden fees. You only pay the plan price.'],
                ['Can I freeze my membership?','Yes, members can freeze their membership for up to 30 days per year due to illness or travel.'],
                ['What payment methods are accepted?','We accept cash, bank transfer, and online payments at the front desk.'],
            ];
            foreach ($faqs as $faq): ?>
            <details style="background:white; border-radius:10px; padding:18px 20px; margin-bottom:12px; box-shadow:var(--shadow); cursor:pointer;">
                <summary style="font-weight:700; font-size:1rem; list-style:none; display:flex; justify-content:space-between; align-items:center;">
                    <?= $faq[0] ?> <i class="fas fa-chevron-down" style="color:var(--primary); font-size:0.8rem;"></i>
                </summary>
                <p style="color:var(--gray); margin-top:12px; font-size:0.93rem;"><?= $faq[1] ?></p>
            </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>

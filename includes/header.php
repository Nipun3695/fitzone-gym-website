<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<!-- Flash Message -->
<?php if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>">
    <?= $flash['message'] ?>
    <span class="flash-close" onclick="this.parentElement.remove()">&times;</span>
</div>
<?php endif; ?>

<!-- Navbar -->
<nav class="navbar">
    <div class="container">
        <a href="<?= SITE_URL ?>/index.php" class="logo">
            <span class="logo-fit">Fit</span><span class="logo-zone">Zone</span>
        </a>

        <button class="nav-toggle" id="navToggle">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="nav-links" id="navLinks">
            <li><a href="<?= SITE_URL ?>/index.php">Home</a></li>
            <li><a href="<?= SITE_URL ?>/pages/about.php">About</a></li>
            <li><a href="<?= SITE_URL ?>/pages/classes.php">Classes</a></li>
            <li><a href="<?= SITE_URL ?>/pages/trainers.php">Trainers</a></li>
            <li><a href="<?= SITE_URL ?>/pages/membership.php">Membership</a></li>
            <li><a href="<?= SITE_URL ?>/pages/blog.php">Blog</a></li>
            <li><a href="<?= SITE_URL ?>/pages/contact.php">Contact</a></li>
            <li><a href="<?= SITE_URL ?>/pages/search.php"><i class="fas fa-search"></i></a></li>

            <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?>
                    <li><a href="<?= SITE_URL ?>/admin/dashboard.php" class="btn btn-outline">Admin Panel</a></li>
                <?php else: ?>
                    <li><a href="<?= SITE_URL ?>/customer/dashboard.php" class="btn btn-outline">My Account</a></li>
                <?php endif; ?>
                <li><a href="<?= SITE_URL ?>/auth/logout.php" class="btn btn-primary">Logout</a></li>
            <?php else: ?>
                <li><a href="<?= SITE_URL ?>/auth/login.php" class="btn btn-outline">Login</a></li>
                <li><a href="<?= SITE_URL ?>/auth/register.php" class="btn btn-primary">Join Now</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

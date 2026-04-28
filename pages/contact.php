<?php
$pageTitle = "Contact";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name))    $errors[] = "Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($message)) $errors[] = "Message is required.";

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt,"sssss",$name,$email,$phone,$subject,$message);
        if (mysqli_stmt_execute($stmt)) {
            setFlash('success', 'Thank you! We received your message and will get back to you shortly.');
            header("Location: " . SITE_URL . "/pages/contact.php"); exit();
        } else { $errors[] = "Failed to send. Please try again."; }
    }
}
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/header.php'; ?>

<div class="page-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you. Reach out with any questions.</p>
        <div class="breadcrumb"><a href="<?= SITE_URL ?>">Home</a> › Contact</div>
    </div>
</div>

<section class="section section-gray">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 360px; gap:32px; align-items:start;">
            <!-- Form -->
            <div class="card" style="padding:36px;">
                <h2 style="margin-bottom:8px;">Send Us a Message</h2>
                <p style="color:var(--gray); margin-bottom:28px;">Fill out the form and we'll respond within 24 hours.</p>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error"><?php foreach($errors as $e): ?><p><?=$e?></p><?php endforeach; ?></div>
                <?php endif; ?>

                <form method="POST" novalidate>
                    <div class="form-cols">
                        <div class="form-group"><label><i class="fas fa-user"></i> Your Name</label><input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required></div>
                        <div class="form-group"><label><i class="fas fa-envelope"></i> Email</label><input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></div>
                    </div>
                    <div class="form-cols">
                        <div class="form-group"><label><i class="fas fa-phone"></i> Phone (optional)</label><input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"></div>
                        <div class="form-group"><label><i class="fas fa-tag"></i> Subject</label><input type="text" name="subject" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"></div>
                    </div>
                    <div class="form-group"><label><i class="fas fa-comment"></i> Message</label><textarea name="message" style="min-height:150px;" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Message</button>
                </form>
            </div>

            <!-- Contact Info -->
            <div style="display:flex; flex-direction:column; gap:20px;">
                <?php
                $info = [
                    ['fas fa-map-marker-alt','Visit Us','123 Fitness Street<br>Kurunegala, Sri Lanka'],
                    ['fas fa-phone','Call Us','+94 37 123 4567<br>+94 37 765 4321'],
                    ['fas fa-envelope','Email Us','info@fitzone.lk<br>support@fitzone.lk'],
                    ['fas fa-clock','Opening Hours','Mon – Fri: 5:00 AM – 11:00 PM<br>Sat – Sun: 6:00 AM – 10:00 PM'],
                ];
                foreach ($info as $item): ?>
                <div class="card" style="padding:20px; display:flex; gap:16px; align-items:flex-start;">
                    <div style="width:44px; height:44px; background:rgba(230,57,70,0.1); border-radius:10px; display:flex; align-items:center; justify-content:center; color:var(--primary); font-size:1.1rem; flex-shrink:0;">
                        <i class="<?=$item[0]?>"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom:6px;"><?=$item[1]?></h4>
                        <p style="color:var(--gray); font-size:0.9rem; line-height:1.6;"><?=$item[2]?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
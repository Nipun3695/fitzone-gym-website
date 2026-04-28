<?php
$pageTitle = "Reports";
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';
requireAdmin();

// Summary stats
$total_members   = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users WHERE role='customer'"))[0];
$total_bookings  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM bookings"))[0];
$confirmed       = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM bookings WHERE status='confirmed'"))[0];
$cancelled       = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM bookings WHERE status='cancelled'"))[0];
$pending         = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM bookings WHERE status='pending'"))[0];
$total_queries   = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM queries"))[0];
$replied_queries = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM queries WHERE status='replied' OR status='closed'"))[0];
$total_classes   = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM classes WHERE is_active=1"))[0];
$total_trainers  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM trainers WHERE is_active=1"))[0];
$total_blogs     = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM blog_posts WHERE is_published=1"))[0];

// Most popular classes
$popular_classes = mysqli_query($conn,"SELECT c.name, c.category, COUNT(b.id) as bookings FROM classes c LEFT JOIN bookings b ON c.id=b.class_id GROUP BY c.id ORDER BY bookings DESC LIMIT 5");

// Recent members
$recent_members = mysqli_query($conn,"SELECT full_name, email, created_at FROM users WHERE role='customer' ORDER BY created_at DESC LIMIT 5");

// Monthly bookings (last 6 months)
$monthly = mysqli_query($conn,"SELECT DATE_FORMAT(created_at,'%b %Y') as month, COUNT(*) as count FROM bookings WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(created_at,'%Y-%m') ORDER BY created_at ASC");
$monthly_data = []; while ($row = mysqli_fetch_assoc($monthly)) $monthly_data[] = $row;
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
            <a href="<?= SITE_URL ?>/admin/respond_query.php"><i class="fas fa-comments"></i> Queries</a>
            <a href="<?= SITE_URL ?>/admin/reports.php" class="active"><i class="fas fa-chart-bar"></i> Reports</a>
            <span class="sidebar-section">Account</span>
            <a href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>
    <main class="dashboard-main">
        <div class="dashboard-header"><h1>System Reports</h1><p>Overview of FitZone platform activity.</p></div>

        <!-- Summary Stats -->
        <div style="display:grid; grid-template-columns:repeat(5,1fr); gap:16px; margin-bottom:32px;">
            <?php
            $summary = [
                ['Members','fas fa-users',$total_members,'blue'],
                ['Bookings','fas fa-calendar-check',$total_bookings,'red'],
                ['Classes','fas fa-dumbbell',$total_classes,'green'],
                ['Trainers','fas fa-user-tie',$total_trainers,'orange'],
                ['Blog Posts','fas fa-blog',$total_blogs,'blue'],
            ];
            foreach ($summary as $s): ?>
            <div class="stat-card">
                <div class="stat-icon <?=$s[3]?>"><i class="<?=$s[1]?>"></i></div>
                <div class="stat-info"><h3><?=$s[2]?></h3><p><?=$s[0]?></p></div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="grid-2" style="gap:24px; margin-bottom:24px;">
            <!-- Booking Status Breakdown -->
            <div class="table-container" style="padding:24px;">
                <h3 style="margin-bottom:20px;">Booking Status Breakdown</h3>
                <?php
                $items = [['Confirmed',$confirmed,'#28a745'],['Pending',$pending,'#ffc107'],['Cancelled',$cancelled,'#dc3545']];
                $max = max($confirmed,$pending,$cancelled,1);
                foreach ($items as $item): ?>
                <div style="margin-bottom:16px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:6px; font-size:0.9rem;">
                        <span><?=$item[0]?></span><strong><?=$item[1]?></strong>
                    </div>
                    <div style="background:var(--border); border-radius:50px; height:10px; overflow:hidden;">
                        <div style="width:<?= $total_bookings > 0 ? round(($item[1]/$total_bookings)*100) : 0 ?>%; background:<?=$item[2]?>; height:100%; border-radius:50px;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <hr style="margin:20px 0; border-color:var(--border);">
                <h4 style="margin-bottom:16px;">Query Resolution</h4>
                <div style="display:flex; gap:20px; font-size:0.9rem;">
                    <div style="flex:1; text-align:center; padding:16px; background:var(--light-gray); border-radius:8px;">
                        <strong style="font-size:1.4rem; display:block; color:var(--primary);"><?=$total_queries?></strong>Total Queries
                    </div>
                    <div style="flex:1; text-align:center; padding:16px; background:var(--light-gray); border-radius:8px;">
                        <strong style="font-size:1.4rem; display:block; color:#28a745;"><?=$replied_queries?></strong>Resolved
                    </div>
                    <div style="flex:1; text-align:center; padding:16px; background:var(--light-gray); border-radius:8px;">
                        <strong style="font-size:1.4rem; display:block; color:#ffc107;"><?=$total_queries-$replied_queries?></strong>Pending
                    </div>
                </div>
            </div>

            <!-- Most Popular Classes -->
            <div class="table-container">
                <div class="table-header"><h3>Most Popular Classes</h3></div>
                <table>
                    <thead><tr><th>Class</th><th>Category</th><th>Bookings</th></tr></thead>
                    <tbody>
                    <?php while ($c = mysqli_fetch_assoc($popular_classes)): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['name']) ?></td>
                            <td><span class="badge badge-info"><?= ucfirst($c['category']) ?></span></td>
                            <td><strong><?= $c['bookings'] ?></strong></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Members -->
        <div class="table-container">
            <div class="table-header"><h3>Recent Members</h3><a href="<?= SITE_URL ?>/admin/manage_users.php" class="btn btn-outline btn-sm">View All</a></div>
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Joined</th></tr></thead>
                <tbody>
                <?php while ($m = mysqli_fetch_assoc($recent_members)): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['full_name']) ?></td>
                        <td><?= htmlspecialchars($m['email']) ?></td>
                        <td><?= date('M d, Y', strtotime($m['created_at'])) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/footer.php'; ?>
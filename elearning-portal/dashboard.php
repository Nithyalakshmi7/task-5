<?php
require_once 'includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/login.php');
$pageTitle = 'Dashboard';
$db = getDB();
$uid = $_SESSION['user_id'];

// Stats
$enrolled = $db->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id=?"); $enrolled->bind_param('i',$uid); $enrolled->execute();
$enrolledCount = $enrolled->get_result()->fetch_row()[0];

$completed = $db->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id=? AND completed=1"); $completed->bind_param('i',$uid); $completed->execute();
$completedCount = $completed->get_result()->fetch_row()[0];

// My courses
$stmt = $db->prepare("SELECT c.*, e.progress, e.enrolled_at, cat.name as category_name FROM enrollments e JOIN courses c ON e.course_id=c.id LEFT JOIN categories cat ON c.category_id=cat.id WHERE e.user_id=? ORDER BY e.enrolled_at DESC");
$stmt->bind_param('i', $uid);
$stmt->execute();
$myCourses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<?php include 'includes/header.php'; ?>

<?php if (isset($_GET['welcome'])): ?>
<div class="alert alert-success" style="margin:0;border-radius:0;text-align:center">
    🎉 Welcome to EduLearn, <?= htmlspecialchars($_SESSION['name']) ?>! Start exploring courses.
</div>
<?php endif; ?>

<div class="dashboard-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-section">
            <div style="padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.1);margin-bottom:8px">
                <div style="font-weight:700;color:#fff"><?= htmlspecialchars($_SESSION['name']) ?></div>
                <div style="font-size:.8rem;color:#94a3b8;text-transform:capitalize"><?= htmlspecialchars($_SESSION['role']) ?></div>
            </div>
            <div class="sidebar-label">Main Menu</div>
            <a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="my-courses.php"><i class="fas fa-book"></i> My Courses</a>
            <a href="courses.php"><i class="fas fa-search"></i> Browse Courses</a>
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
        </div>
        <?php if (isAdmin()): ?>
        <div class="sidebar-section" style="margin-top:16px">
            <div class="sidebar-label">Admin</div>
            <a href="admin/index.php"><i class="fas fa-tachometer-alt"></i> Admin Panel</a>
            <a href="admin/users.php"><i class="fas fa-users"></i> Manage Users</a>
            <a href="admin/courses.php"><i class="fas fa-book-open"></i> Manage Courses</a>
        </div>
        <?php endif; ?>
        <div style="margin-top:auto;padding:24px">
            <a href="php/logout.php" style="color:#ef4444"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </aside>

    <!-- Main -->
    <main class="dashboard-main">
        <h1 style="font-size:1.6rem;font-weight:700;margin-bottom:8px">Welcome back, <?= htmlspecialchars($_SESSION['name']) ?>! 👋</h1>
        <p style="color:#64748b;margin-bottom:28px">Here's your learning summary</p>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background:#4f46e5"><i class="fas fa-book"></i></div>
                <div class="stat-info">
                    <div class="label">Enrolled Courses</div>
                    <div class="value"><?= $enrolledCount ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#10b981"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <div class="label">Completed</div>
                    <div class="value"><?= $completedCount ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#f59e0b"><i class="fas fa-fire"></i></div>
                <div class="stat-info">
                    <div class="label">In Progress</div>
                    <div class="value"><?= $enrolledCount - $completedCount ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#06b6d4"><i class="fas fa-certificate"></i></div>
                <div class="stat-info">
                    <div class="label">Certificates</div>
                    <div class="value"><?= $completedCount ?></div>
                </div>
            </div>
        </div>

        <!-- Progress Chart -->
        <div class="chart-grid">
            <div class="chart-card">
                <h3>Course Progress Overview</h3>
                <div class="chart-wrap">
                    <canvas id="progressChart"></canvas>
                </div>
            </div>
            <div class="chart-card">
                <h3>Learning Activity</h3>
                <div class="chart-wrap">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>
        </div>

        <!-- My Courses -->
        <div class="table-card">
            <div class="table-header">
                <h3>My Enrolled Courses</h3>
                <a href="courses.php" class="btn btn-primary btn-sm">Browse More</a>
            </div>
            <?php if (empty($myCourses)): ?>
            <div style="text-align:center;padding:48px;color:#64748b">
                <i class="fas fa-book-open fa-3x" style="margin-bottom:16px;opacity:.3"></i>
                <p>You haven't enrolled in any courses yet.</p>
                <a href="courses.php" class="btn btn-primary" style="margin-top:12px">Browse Courses</a>
            </div>
            <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr><th>Course</th><th>Category</th><th>Progress</th><th>Enrolled</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php foreach ($myCourses as $c): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($c['title']) ?></strong></td>
                    <td><?= htmlspecialchars($c['category_name'] ?? 'General') ?></td>
                    <td>
                        <div style="min-width:120px">
                            <div class="progress-bar"><div class="progress-fill" style="width:<?= $c['progress'] ?>%"></div></div>
                            <small style="color:#64748b"><?= $c['progress'] ?>%</small>
                        </div>
                    </td>
                    <td style="color:#64748b;font-size:.85rem"><?= date('M d, Y', strtotime($c['enrolled_at'])) ?></td>
                    <td><a href="course-detail.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm">Continue</a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </main>
</div>

<script>
// Progress Chart
const labels = <?= json_encode(array_column($myCourses, 'title')) ?>.map(t => t.length > 20 ? t.substr(0,20)+'...' : t);
const progressData = <?= json_encode(array_column($myCourses, 'progress')) ?>;

new Chart(document.getElementById('progressChart'), {
    type: 'bar',
    data: {
        labels: labels.length ? labels : ['No Courses'],
        datasets: [{
            label: 'Progress %',
            data: progressData.length ? progressData : [0],
            backgroundColor: '#4f46e5',
            borderRadius: 6
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { max: 100 } } }
});

// Activity Chart
new Chart(document.getElementById('activityChart'), {
    type: 'doughnut',
    data: {
        labels: ['Completed', 'In Progress', 'Not Started'],
        datasets: [{ data: [<?= $completedCount ?>, <?= max(0, $enrolledCount-$completedCount) ?>, <?= max(0, 5-$enrolledCount) ?>], backgroundColor: ['#10b981','#4f46e5','#e2e8f0'] }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});
</script>

<?php include 'includes/footer.php'; ?>

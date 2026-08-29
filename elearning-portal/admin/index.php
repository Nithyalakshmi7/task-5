<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
$pageTitle = 'Admin Dashboard';
$db = getDB();

$stats = [
    'users'       => $db->query("SELECT COUNT(*) FROM users")->fetch_row()[0],
    'students'    => $db->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetch_row()[0],
    'courses'     => $db->query("SELECT COUNT(*) FROM courses")->fetch_row()[0],
    'enrollments' => $db->query("SELECT COUNT(*) FROM enrollments")->fetch_row()[0],
];

$recentUsers = $db->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
$recentEnrollments = $db->query("SELECT e.*, u.name as student, c.title as course FROM enrollments e JOIN users u ON e.user_id=u.id JOIN courses c ON e.course_id=c.id ORDER BY e.enrolled_at DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);

// Monthly enrollments for chart
$monthly = $db->query("SELECT DATE_FORMAT(enrolled_at,'%b') as month, COUNT(*) as count FROM enrollments WHERE enrolled_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY MONTH(enrolled_at) ORDER BY enrolled_at ASC")->fetch_all(MYSQLI_ASSOC);
?>
<?php include '../includes/header.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div style="padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.1);margin-bottom:8px">
            <div style="font-weight:700;color:#fff">Admin Panel</div>
            <div style="font-size:.8rem;color:#94a3b8"><?= htmlspecialchars($_SESSION['name']) ?></div>
        </div>
        <div class="sidebar-label">Dashboard</div>
        <a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Overview</a>
        <a href="users.php"><i class="fas fa-users"></i> Users</a>
        <a href="courses.php"><i class="fas fa-book-open"></i> Courses</a>
        <a href="enrollments.php"><i class="fas fa-user-plus"></i> Enrollments</a>
        <div class="sidebar-label" style="margin-top:16px">Site</div>
        <a href="../index.php"><i class="fas fa-home"></i> View Site</a>
        <a href="../php/logout.php" style="color:#ef4444 !important"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>

    <main class="dashboard-main">
        <h1 style="font-size:1.6rem;font-weight:700;margin-bottom:4px">Admin Dashboard</h1>
        <p style="color:#64748b;margin-bottom:28px">Platform analytics and management</p>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background:#4f46e5"><i class="fas fa-users"></i></div>
                <div class="stat-info"><div class="label">Total Users</div><div class="value" data-count="<?= $stats['users'] ?>"><?= $stats['users'] ?></div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#10b981"><i class="fas fa-user-graduate"></i></div>
                <div class="stat-info"><div class="label">Students</div><div class="value" data-count="<?= $stats['students'] ?>"><?= $stats['students'] ?></div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#f59e0b"><i class="fas fa-book"></i></div>
                <div class="stat-info"><div class="label">Courses</div><div class="value" data-count="<?= $stats['courses'] ?>"><?= $stats['courses'] ?></div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#06b6d4"><i class="fas fa-user-plus"></i></div>
                <div class="stat-info"><div class="label">Enrollments</div><div class="value" data-count="<?= $stats['enrollments'] ?>"><?= $stats['enrollments'] ?></div></div>
            </div>
        </div>

        <!-- Charts -->
        <div class="chart-grid">
            <div class="chart-card">
                <h3>Monthly Enrollments (Last 6 Months)</h3>
                <div class="chart-wrap"><canvas id="enrollChart"></canvas></div>
            </div>
            <div class="chart-card">
                <h3>User Roles Distribution</h3>
                <div class="chart-wrap"><canvas id="rolesChart"></canvas></div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
            <!-- Recent Users -->
            <div class="table-card">
                <div class="table-header">
                    <h3>Recent Users</h3>
                    <a href="users.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <table class="data-table">
                    <thead><tr><th>Name</th><th>Role</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentUsers as $u): ?>
                    <tr>
                        <td>
                            <div style="font-weight:600"><?= htmlspecialchars($u['name']) ?></div>
                            <div style="font-size:.8rem;color:#64748b"><?= htmlspecialchars($u['email']) ?></div>
                        </td>
                        <td><span class="badge badge-primary"><?= $u['role'] ?></span></td>
                        <td><span class="badge <?= $u['is_verified'] ? 'badge-success' : 'badge-warning' ?>"><?= $u['is_verified'] ? 'Verified' : 'Pending' ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Recent Enrollments -->
            <div class="table-card">
                <div class="table-header">
                    <h3>Recent Enrollments</h3>
                    <a href="enrollments.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <table class="data-table">
                    <thead><tr><th>Student</th><th>Course</th><th>Progress</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentEnrollments as $e): ?>
                    <tr>
                        <td style="font-weight:600"><?= htmlspecialchars($e['student']) ?></td>
                        <td style="font-size:.85rem"><?= htmlspecialchars(substr($e['course'],0,30)) ?>...</td>
                        <td>
                            <div class="progress-bar" style="width:80px"><div class="progress-fill" style="width:<?= $e['progress'] ?>%"></div></div>
                            <small><?= $e['progress'] ?>%</small>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
const months = <?= json_encode(array_column($monthly, 'month')) ?>;
const counts = <?= json_encode(array_column($monthly, 'count')) ?>;

new Chart(document.getElementById('enrollChart'), {
    type: 'line',
    data: {
        labels: months.length ? months : ['Jan','Feb','Mar','Apr','May','Jun'],
        datasets: [{
            label: 'Enrollments',
            data: counts.length ? counts : [0,0,0,0,0,0],
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79,70,229,0.1)',
            fill: true,
            tension: 0.4,
            pointRadius: 5
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});

new Chart(document.getElementById('rolesChart'), {
    type: 'doughnut',
    data: {
        labels: ['Students','Instructors','Admins'],
        datasets: [{
            data: [<?= $stats['students'] ?>, <?= $db->query("SELECT COUNT(*) FROM users WHERE role='instructor'")->fetch_row()[0] ?>, <?= $db->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetch_row()[0] ?>],
            backgroundColor: ['#4f46e5','#10b981','#f59e0b']
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});
</script>

<?php include '../includes/footer.php'; ?>

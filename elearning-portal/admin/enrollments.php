<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
$pageTitle = 'Enrollments';
$db = getDB();

$enrollments = $db->query("SELECT e.*, u.name as student_name, u.email, c.title as course_title FROM enrollments e JOIN users u ON e.user_id=u.id JOIN courses c ON e.course_id=c.id ORDER BY e.enrolled_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<div class="dashboard-layout">
    <aside class="sidebar">
        <div style="padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.1);margin-bottom:8px">
            <div style="font-weight:700;color:#fff">Admin Panel</div>
        </div>
        <a href="index.php"><i class="fas fa-tachometer-alt"></i> Overview</a>
        <a href="users.php"><i class="fas fa-users"></i> Users</a>
        <a href="courses.php"><i class="fas fa-book-open"></i> Courses</a>
        <a href="enrollments.php" class="active"><i class="fas fa-user-plus"></i> Enrollments</a>
        <a href="../index.php"><i class="fas fa-home"></i> View Site</a>
        <a href="../php/logout.php" style="color:#ef4444!important"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>
    <main class="dashboard-main">
        <h1 style="font-size:1.5rem;font-weight:700;margin-bottom:24px">All Enrollments (<?= count($enrollments) ?>)</h1>
        <div class="table-card">
            <table class="data-table">
                <thead><tr><th>Student</th><th>Course</th><th>Progress</th><th>Enrolled On</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($enrollments as $e): ?>
                <tr>
                    <td>
                        <div style="font-weight:600"><?= htmlspecialchars($e['student_name']) ?></div>
                        <div style="font-size:.8rem;color:#64748b"><?= htmlspecialchars($e['email']) ?></div>
                    </td>
                    <td><?= htmlspecialchars($e['course_title']) ?></td>
                    <td>
                        <div class="progress-bar" style="width:100px"><div class="progress-fill" style="width:<?= $e['progress'] ?>%"></div></div>
                        <small><?= $e['progress'] ?>%</small>
                    </td>
                    <td style="font-size:.85rem;color:#64748b"><?= date('M d, Y', strtotime($e['enrolled_at'])) ?></td>
                    <td><span class="badge <?= $e['completed'] ? 'badge-success' : 'badge-warning' ?>"><?= $e['completed'] ? 'Completed' : 'In Progress' ?></span></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php include '../includes/footer.php'; ?>

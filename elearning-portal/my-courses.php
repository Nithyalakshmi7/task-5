<?php
require_once 'includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/login.php');
$pageTitle = 'My Courses';
$db = getDB();
$uid = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT c.*, e.progress, e.enrolled_at, e.completed, cat.name as category_name FROM enrollments e JOIN courses c ON e.course_id=c.id LEFT JOIN categories cat ON c.category_id=cat.id WHERE e.user_id=? ORDER BY e.enrolled_at DESC");
$stmt->bind_param('i', $uid);
$stmt->execute();
$courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<?php include 'includes/header.php'; ?>
<div style="background:linear-gradient(135deg,#1e293b,#334155);color:#fff;padding:40px 24px">
    <div class="container">
        <h1 style="font-size:2rem;font-weight:800;margin-bottom:8px">My Courses</h1>
        <p style="opacity:.8"><?= count($courses) ?> enrolled course<?= count($courses) != 1 ? 's' : '' ?></p>
    </div>
</div>

<div class="section">
    <div class="container">
        <?php if (empty($courses)): ?>
        <div style="text-align:center;padding:64px;color:#64748b">
            <i class="fas fa-book-open fa-4x" style="margin-bottom:20px;opacity:.2"></i>
            <h2>No courses yet!</h2>
            <p>Browse our catalog and enroll in a course to get started.</p>
            <a href="courses.php" class="btn btn-primary" style="margin-top:16px">Browse Courses</a>
        </div>
        <?php else: ?>
        <div class="courses-grid">
            <?php foreach ($courses as $c): ?>
            <div class="course-card">
                <div class="course-card-img"><i class="fas fa-book-open fa-3x"></i></div>
                <div class="course-card-body">
                    <?php if ($c['completed']): ?>
                    <span class="badge badge-success" style="margin-bottom:8px"><i class="fas fa-check"></i> Completed</span>
                    <?php endif; ?>
                    <h3 class="course-card-title"><?= htmlspecialchars($c['title']) ?></h3>
                    <div class="course-card-meta">
                        <span><i class="fas fa-tag"></i> <?= htmlspecialchars($c['category_name'] ?? '') ?></span>
                        <span><i class="fas fa-clock"></i> <?= htmlspecialchars($c['duration'] ?? '') ?></span>
                    </div>
                    <div style="margin-bottom:12px">
                        <div style="display:flex;justify-content:space-between;font-size:.85rem;color:#64748b;margin-bottom:4px">
                            <span>Progress</span><span><?= $c['progress'] ?>%</span>
                        </div>
                        <div class="progress-bar"><div class="progress-fill" style="width:<?= $c['progress'] ?>%"></div></div>
                    </div>
                    <a href="course-detail.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-block">
                        <?= $c['progress'] > 0 ? 'Continue Learning' : 'Start Course' ?>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>

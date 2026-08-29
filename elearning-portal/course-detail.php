<?php
require_once 'includes/config.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(SITE_URL . '/courses.php');
$db = getDB();

$stmt = $db->prepare("SELECT c.*, u.name as instructor_name, cat.name as category_name FROM courses c LEFT JOIN users u ON c.instructor_id=u.id LEFT JOIN categories cat ON c.category_id=cat.id WHERE c.id=? AND c.status='active'");
$stmt->bind_param('i', $id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();
if (!$course) redirect(SITE_URL . '/courses.php');

$pageTitle = $course['title'];
$lessons = $db->prepare("SELECT * FROM lessons WHERE course_id=? ORDER BY order_num ASC");
$lessons->bind_param('i', $id);
$lessons->execute();
$lessons = $lessons->get_result()->fetch_all(MYSQLI_ASSOC);

$isEnrolled = false;
$enrollment = null;
$completedLessons = [];

if (isLoggedIn()) {
    $stmt2 = $db->prepare("SELECT * FROM enrollments WHERE user_id=? AND course_id=?");
    $stmt2->bind_param('ii', $_SESSION['user_id'], $id);
    $stmt2->execute();
    $enrollment = $stmt2->get_result()->fetch_assoc();
    $isEnrolled = (bool)$enrollment;

    if ($isEnrolled) {
        $stmt3 = $db->prepare("SELECT lesson_id FROM lesson_progress WHERE user_id=? AND completed=1");
        $stmt3->bind_param('i', $_SESSION['user_id']);
        $stmt3->execute();
        $completedLessons = array_column($stmt3->get_result()->fetch_all(MYSQLI_ASSOC), 'lesson_id');
    }
}

// Enroll action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
    if (!isLoggedIn()) redirect(SITE_URL . '/login.php');
    $ins = $db->prepare("INSERT IGNORE INTO enrollments (user_id, course_id) VALUES (?,?)");
    $ins->bind_param('ii', $_SESSION['user_id'], $id);
    $ins->execute();
    redirect("course-detail.php?id=$id&enrolled=1");
}
?>
<?php include 'includes/header.php'; ?>

<div class="course-detail-header">
    <div class="container">
        <div style="font-size:.85rem;color:#94a3b8;margin-bottom:12px">
            <a href="courses.php" style="color:#94a3b8">Courses</a> › <?= htmlspecialchars($course['category_name'] ?? '') ?>
        </div>
        <h1><?= htmlspecialchars($course['title']) ?></h1>
        <p style="color:#94a3b8;margin:12px 0"><?= htmlspecialchars($course['description'] ?? '') ?></p>
        <div style="display:flex;gap:24px;flex-wrap:wrap;font-size:.9rem;color:#94a3b8">
            <span><i class="fas fa-user"></i> <?= htmlspecialchars($course['instructor_name'] ?? 'Instructor') ?></span>
            <span><i class="fas fa-clock"></i> <?= htmlspecialchars($course['duration'] ?? 'N/A') ?></span>
            <span><i class="fas fa-signal"></i> <?= htmlspecialchars($course['level']) ?></span>
            <span><i class="fas fa-book"></i> <?= count($lessons) ?> lessons</span>
        </div>
    </div>
</div>

<div class="course-detail-body">
    <!-- Left: Lessons -->
    <div>
        <?php if ($isEnrolled): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> You're enrolled! Track your progress below.</div>
        <div style="margin-bottom:20px">
            <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                <span style="font-weight:600">Progress</span>
                <span id="progressLabel"><?= $enrollment['progress'] ?>%</span>
            </div>
            <div class="progress-bar" style="height:12px"><div class="progress-fill" id="progressFill" style="width:<?= $enrollment['progress'] ?>%"></div></div>
        </div>
        <?php endif; ?>

        <?php if (isset($_GET['enrolled'])): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> Successfully enrolled! 🎉</div>
        <?php endif; ?>

        <div class="table-card">
            <div class="table-header"><h3>Course Content</h3><span style="color:#64748b;font-size:.9rem"><?= count($lessons) ?> lessons</span></div>
            <ul class="lesson-list">
                <?php if (empty($lessons)): ?>
                <li style="padding:20px;color:#64748b;text-align:center">No lessons added yet.</li>
                <?php endif; ?>
                <?php foreach ($lessons as $i => $lesson): ?>
                <?php $done = in_array($lesson['id'], $completedLessons); ?>
                <li class="lesson-item <?= $done ? 'done' : '' ?>" id="lesson-<?= $lesson['id'] ?>"
                    <?php if ($isEnrolled): ?>onclick="markLesson(<?= $lesson['id'] ?>, <?= $id ?>)"<?php endif; ?>>
                    <div class="icon"><i class="fas fa-<?= $done ? 'check' : 'play' ?>"></i></div>
                    <div style="flex:1">
                        <div style="font-weight:600;font-size:.9rem"><?= htmlspecialchars($lesson['title']) ?></div>
                        <div style="font-size:.8rem;color:#64748b">Lesson <?= $i+1 ?> <?= $isEnrolled ? '· Click to mark complete' : '' ?></div>
                    </div>
                    <?php if ($done): ?><span class="badge badge-success">Done</span><?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <!-- Right: Enroll Card -->
    <div>
        <div class="table-card" style="padding:24px;position:sticky;top:88px">
            <div style="text-align:center;margin-bottom:20px">
                <div style="font-size:2.5rem;font-weight:800;color:<?= $course['price']>0 ? '#4f46e5' : '#10b981' ?>">
                    <?= $course['price'] > 0 ? '₹' . number_format($course['price'], 2) : 'FREE' ?>
                </div>
            </div>

            <?php if ($isEnrolled): ?>
                <div class="btn btn-success btn-block" style="cursor:default"><i class="fas fa-check"></i> Enrolled</div>
                <a href="course-detail.php?id=<?= $id ?>" class="btn btn-outline btn-block" style="margin-top:10px">Start Learning</a>
            <?php elseif (isLoggedIn()): ?>
                <form method="POST">
                    <button type="submit" name="enroll" class="btn btn-primary btn-block btn-lg">
                        <?= $course['price'] > 0 ? 'Enroll Now' : 'Enroll for Free' ?>
                    </button>
                </form>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary btn-block btn-lg">Login to Enroll</a>
                <p style="text-align:center;margin-top:12px;font-size:.85rem;color:#64748b">
                    No account? <a href="register.php" style="color:#4f46e5">Sign up free</a>
                </p>
            <?php endif; ?>

            <hr style="margin:20px 0;border-color:#e2e8f0">
            <div style="display:flex;flex-direction:column;gap:10px;font-size:.9rem;color:#64748b">
                <div><i class="fas fa-book" style="width:20px;color:#4f46e5"></i> <?= count($lessons) ?> lessons</div>
                <div><i class="fas fa-clock" style="width:20px;color:#4f46e5"></i> <?= htmlspecialchars($course['duration'] ?? 'N/A') ?></div>
                <div><i class="fas fa-signal" style="width:20px;color:#4f46e5"></i> <?= htmlspecialchars($course['level']) ?></div>
                <div><i class="fas fa-certificate" style="width:20px;color:#4f46e5"></i> Certificate on completion</div>
                <div><i class="fas fa-mobile-alt" style="width:20px;color:#4f46e5"></i> Access on all devices</div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
$pageTitle = 'Manage Courses';
$db = getDB();
$msg = $error = '';

// Add course
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $desc = sanitize($_POST['description'] ?? '');
    $cat = (int)($_POST['category_id'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);
    $dur = sanitize($_POST['duration'] ?? '');
    $level = sanitize($_POST['level'] ?? 'Beginner');
    $instructor_id = $_SESSION['user_id'];

    if (!$title) {
        $error = 'Course title is required.';
    } else {
        $stmt = $db->prepare("INSERT INTO courses (title, description, category_id, instructor_id, price, duration, level) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param('ssiidss', $title, $desc, $cat, $instructor_id, $price, $dur, $level);
        $stmt->execute();
        $msg = 'Course added successfully!';
    }
}

// Toggle status
if (isset($_GET['toggle'])) {
    $cid = (int)$_GET['toggle'];
    $db->query("UPDATE courses SET status = IF(status='active','inactive','active') WHERE id=$cid");
    $msg = 'Course status updated.';
}

// Delete
if (isset($_GET['delete'])) {
    $cid = (int)$_GET['delete'];
    $db->prepare("DELETE FROM courses WHERE id=?")->bind_param('i', $cid);
    $db->query("DELETE FROM courses WHERE id=$cid");
    $msg = 'Course deleted.';
}

$courses = $db->query("SELECT c.*, cat.name as category_name, u.name as instructor_name, (SELECT COUNT(*) FROM enrollments WHERE course_id=c.id) as enroll_count FROM courses c LEFT JOIN categories cat ON c.category_id=cat.id LEFT JOIN users u ON c.instructor_id=u.id ORDER BY c.created_at DESC")->fetch_all(MYSQLI_ASSOC);
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<div class="dashboard-layout">
    <aside class="sidebar">
        <div style="padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.1);margin-bottom:8px">
            <div style="font-weight:700;color:#fff">Admin Panel</div>
        </div>
        <a href="index.php"><i class="fas fa-tachometer-alt"></i> Overview</a>
        <a href="users.php"><i class="fas fa-users"></i> Users</a>
        <a href="courses.php" class="active"><i class="fas fa-book-open"></i> Courses</a>
        <a href="enrollments.php"><i class="fas fa-user-plus"></i> Enrollments</a>
        <a href="../index.php"><i class="fas fa-home"></i> View Site</a>
        <a href="../php/logout.php" style="color:#ef4444!important"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>
    <main class="dashboard-main">
        <h1 style="font-size:1.5rem;font-weight:700;margin-bottom:24px">Manage Courses</h1>

        <?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check"></i> <?= $msg ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>

        <!-- Add Course Form -->
        <div class="table-card" style="padding:24px;margin-bottom:24px">
            <h3 style="margin-bottom:20px">Add New Course</h3>
            <form method="POST" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px">
                <div class="form-group" style="margin-bottom:0">
                    <label>Course Title *</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. React for Beginners" required>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label>Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">-- Select --</option>
                        <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label>Level</label>
                    <select name="level" class="form-select">
                        <option>Beginner</option><option>Intermediate</option><option>Advanced</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label>Price (₹) — 0 for free</label>
                    <input type="number" name="price" class="form-control" placeholder="0.00" min="0" step="0.01">
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label>Duration</label>
                    <input type="text" name="duration" class="form-control" placeholder="e.g. 20 hours">
                </div>
                <div class="form-group" style="margin-bottom:0;grid-column:1/-1">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Brief course description..."></textarea>
                </div>
                <div style="grid-column:1/-1">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add Course</button>
                </div>
            </form>
        </div>

        <div class="table-card">
            <div class="table-header"><h3><?= count($courses) ?> Courses</h3></div>
            <table class="data-table">
                <thead><tr><th>Title</th><th>Category</th><th>Level</th><th>Price</th><th>Enrolled</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($courses as $c): ?>
                <tr>
                    <td>
                        <div style="font-weight:600"><?= htmlspecialchars($c['title']) ?></div>
                        <div style="font-size:.8rem;color:#64748b"><?= htmlspecialchars($c['instructor_name'] ?? '') ?></div>
                    </td>
                    <td><?= htmlspecialchars($c['category_name'] ?? 'General') ?></td>
                    <td><span class="badge badge-info"><?= $c['level'] ?></span></td>
                    <td><?= $c['price'] > 0 ? '₹'.$c['price'] : '<span class="badge badge-success">Free</span>' ?></td>
                    <td><?= $c['enroll_count'] ?> students</td>
                    <td><span class="badge <?= $c['status']==='active' ? 'badge-success' : 'badge-danger' ?>"><?= ucfirst($c['status']) ?></span></td>
                    <td style="display:flex;gap:6px">
                        <a href="?toggle=<?= $c['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-toggle-on"></i></a>
                        <a href="?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this course and all its data?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php include '../includes/footer.php'; ?>

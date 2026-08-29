<?php
require_once 'includes/config.php';
$pageTitle = 'All Courses';
$db = getDB();

$cat = sanitize($_GET['cat'] ?? '');
$search = sanitize($_GET['q'] ?? '');
$level = sanitize($_GET['level'] ?? '');

$where = ["c.status='active'"];
$params = [];
$types = '';

if ($cat) {
    $where[] = "cat.slug = ?";
    $params[] = $cat; $types .= 's';
}
if ($search) {
    $where[] = "(c.title LIKE ? OR c.description LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $types .= 'ss';
}
if ($level) {
    $where[] = "c.level = ?";
    $params[] = $level; $types .= 's';
}

$whereSQL = implode(' AND ', $where);
$stmt = $db->prepare("SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id=cat.id WHERE $whereSQL ORDER BY c.created_at DESC");
if ($params) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>
<?php include 'includes/header.php'; ?>

<div style="background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;padding:48px 24px;text-align:center">
    <h1 style="font-size:2.2rem;font-weight:800;margin-bottom:12px">Explore All Courses</h1>
    <form method="GET" style="display:flex;gap:8px;max-width:500px;margin:0 auto">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search courses..." class="form-control" style="flex:1">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
</div>

<div class="section">
    <div class="container">
        <div style="display:flex;gap:24px;flex-wrap:wrap;margin-bottom:24px;align-items:center">
            <div>
                <strong><?= count($courses) ?></strong> course<?= count($courses) != 1 ? 's' : ''?> found
            </div>
            <div class="filters" style="margin-bottom:0">
                <a href="courses.php" class="filter-btn <?= !$cat && !$level ? 'active' : '' ?>">All</a>
                <?php foreach ($categories as $c): ?>
                <a href="?cat=<?= $c['slug'] ?>" class="filter-btn <?= $cat === $c['slug'] ? 'active' : '' ?>"><?= htmlspecialchars($c['name']) ?></a>
                <?php endforeach; ?>
            </div>
            <select class="form-select" style="width:auto" onchange="location.href=this.value">
                <option value="courses.php">All Levels</option>
                <option value="?level=Beginner" <?= $level==='Beginner'?'selected':'' ?>>Beginner</option>
                <option value="?level=Intermediate" <?= $level==='Intermediate'?'selected':'' ?>>Intermediate</option>
                <option value="?level=Advanced" <?= $level==='Advanced'?'selected':'' ?>>Advanced</option>
            </select>
        </div>

        <?php if (empty($courses)): ?>
        <div style="text-align:center;padding:64px;color:#64748b">
            <i class="fas fa-search fa-3x" style="margin-bottom:16px;opacity:.3"></i>
            <p>No courses found. Try a different search or category.</p>
            <a href="courses.php" class="btn btn-primary" style="margin-top:12px">View All Courses</a>
        </div>
        <?php else: ?>
        <div class="courses-grid">
            <?php foreach ($courses as $course): ?>
            <?php $lc = ['Beginner'=>'beginner','Intermediate'=>'intermediate','Advanced'=>'advanced'][$course['level']] ?? 'beginner'; ?>
            <div class="course-card">
                <div class="course-card-img"><i class="fas fa-book-open fa-3x"></i></div>
                <div class="course-card-body">
                    <span class="course-badge badge-<?= $lc ?>"><?= htmlspecialchars($course['level']) ?></span>
                    <h3 class="course-card-title"><?= htmlspecialchars($course['title']) ?></h3>
                    <div class="course-card-meta">
                        <span><i class="fas fa-clock"></i> <?= htmlspecialchars($course['duration'] ?? 'N/A') ?></span>
                        <span><i class="fas fa-tag"></i> <?= htmlspecialchars($course['category_name'] ?? '') ?></span>
                    </div>
                    <p style="font-size:.88rem;color:#64748b;margin-bottom:12px"><?= htmlspecialchars(substr($course['description'] ?? '', 0, 90)) ?>...</p>
                    <div class="course-card-footer">
                        <?php if ($course['price'] > 0): ?>
                            <span class="course-price">₹<?= number_format($course['price'], 2) ?></span>
                        <?php else: ?>
                            <span class="course-price free">FREE</span>
                        <?php endif; ?>
                        <a href="course-detail.php?id=<?= $course['id'] ?>" class="btn btn-primary btn-sm">View Course</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

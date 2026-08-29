<?php
require_once 'includes/config.php';
$pageTitle = 'Home';
$db = getDB();

$courses = $db->query("SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id = cat.id WHERE c.status='active' ORDER BY c.created_at DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);
$stats = [
    'students' => $db->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetch_row()[0],
    'courses'  => $db->query("SELECT COUNT(*) FROM courses WHERE status='active'")->fetch_row()[0],
    'instructors' => $db->query("SELECT COUNT(*) FROM users WHERE role='instructor'")->fetch_row()[0],
];
?>
<?php include 'includes/header.php'; ?>

<!-- Hero -->
<section class="hero">
    <h1>Learn Without Limits</h1>
    <p>Explore thousands of courses from top instructors. Gain skills, earn certificates, and advance your career.</p>
    <div class="hero-btns">
        <a href="courses.php" class="btn btn-primary btn-lg">Browse Courses</a>
        <?php if (!isLoggedIn()): ?>
        <a href="register.php" class="btn btn-outline btn-lg" style="border-color:#fff;color:#fff">Get Started Free</a>
        <?php endif; ?>
    </div>
    <div class="hero-stats">
        <div class="hero-stat"><div class="num"><?= number_format($stats['students']) ?>+</div><div class="label">Students</div></div>
        <div class="hero-stat"><div class="num"><?= number_format($stats['courses']) ?>+</div><div class="label">Courses</div></div>
        <div class="hero-stat"><div class="num"><?= number_format($stats['instructors']) ?>+</div><div class="label">Instructors</div></div>
        <div class="hero-stat"><div class="num">4.8★</div><div class="label">Avg Rating</div></div>
    </div>
</section>

<!-- Featured Courses -->
<section class="section" style="background:#fff">
    <div class="container">
        <div class="section-header">
            <h2>Featured Courses</h2>
            <p>Hand-picked courses to kickstart your learning journey</p>
        </div>

        <!-- Filters -->
        <div class="filters" id="filterBar">
            <button class="filter-btn active" onclick="filterCourses('', this)">All</button>
            <?php
            $cats = $db->query("SELECT * FROM categories ORDER BY name");
            while ($cat = $cats->fetch_assoc()):
            ?>
            <button class="filter-btn" onclick="filterCourses('<?= $cat['slug'] ?>', this)"><?= htmlspecialchars($cat['name']) ?></button>
            <?php endwhile; ?>
        </div>

        <div class="courses-grid" id="coursesGrid">
            <?php foreach ($courses as $course): ?>
            <?php
                $levelClass = ['Beginner'=>'beginner','Intermediate'=>'intermediate','Advanced'=>'advanced'][$course['level']] ?? 'beginner';
            ?>
            <div class="course-card">
                <div class="course-card-img"><i class="fas fa-book-open fa-3x"></i></div>
                <div class="course-card-body">
                    <span class="course-badge badge-<?= $levelClass ?>"><?= htmlspecialchars($course['level']) ?></span>
                    <h3 class="course-card-title"><?= htmlspecialchars($course['title']) ?></h3>
                    <div class="course-card-meta">
                        <span><i class="fas fa-clock"></i> <?= htmlspecialchars($course['duration'] ?? 'N/A') ?></span>
                        <span><i class="fas fa-tag"></i> <?= htmlspecialchars($course['category_name'] ?? '') ?></span>
                    </div>
                    <p style="font-size:.88rem;color:#64748b;margin-bottom:12px"><?= htmlspecialchars(substr($course['description'] ?? '', 0, 80)) ?>...</p>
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

        <div style="text-align:center;margin-top:32px">
            <a href="courses.php" class="btn btn-outline">View All Courses →</a>
        </div>
    </div>
</section>

<!-- Why EduLearn -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose EduLearn?</h2>
            <p>We provide the best learning experience</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;text-align:center">
            <?php $features = [
                ['fas fa-video','Expert Instructors','Learn from industry professionals with real-world experience.'],
                ['fas fa-mobile-alt','Learn Anywhere','Access courses on any device, anytime you want.'],
                ['fas fa-certificate','Earn Certificates','Get certified and showcase your skills to employers.'],
                ['fas fa-headset','24/7 Support','Get help whenever you need it from our support team.'],
            ]; foreach ($features as [$icon, $title, $desc]): ?>
            <div style="background:#fff;border-radius:12px;padding:32px 24px;box-shadow:0 4px 6px -1px rgba(0,0,0,.1);border:1px solid #e2e8f0">
                <div style="font-size:2.5rem;color:#4f46e5;margin-bottom:16px"><i class="<?= $icon ?>"></i></div>
                <h3 style="font-size:1.1rem;margin-bottom:8px"><?= $title ?></h3>
                <p style="color:#64748b;font-size:.9rem"><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

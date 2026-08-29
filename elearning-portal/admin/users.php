<?php
require_once '../includes/config.php';
if (!isAdmin()) redirect(SITE_URL . '/login.php');
$pageTitle = 'Manage Users';
$db = getDB();
$msg = '';

// Delete user
if (isset($_GET['delete']) && (int)$_GET['delete'] > 1) {
    $stmt = $db->prepare("DELETE FROM users WHERE id=? AND role != 'admin'");
    $stmt->bind_param('i', $_GET['delete']);
    $stmt->execute();
    $msg = 'User deleted.';
}

// Toggle verify
if (isset($_GET['toggle'])) {
    $uid = (int)$_GET['toggle'];
    $db->prepare("UPDATE users SET is_verified = 1 - is_verified WHERE id=?")->bind_param('i', $uid);
    $db->query("UPDATE users SET is_verified = 1 - is_verified WHERE id=$uid");
    $msg = 'Status updated.';
}

$users = $db->query("SELECT u.*, (SELECT COUNT(*) FROM enrollments WHERE user_id=u.id) as enrolled_count FROM users u ORDER BY u.created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<div class="dashboard-layout">
    <aside class="sidebar">
        <div style="padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.1);margin-bottom:8px">
            <div style="font-weight:700;color:#fff">Admin Panel</div>
        </div>
        <a href="index.php"><i class="fas fa-tachometer-alt"></i> Overview</a>
        <a href="users.php" class="active"><i class="fas fa-users"></i> Users</a>
        <a href="courses.php"><i class="fas fa-book-open"></i> Courses</a>
        <a href="enrollments.php"><i class="fas fa-user-plus"></i> Enrollments</a>
        <a href="../index.php"><i class="fas fa-home"></i> View Site</a>
        <a href="../php/logout.php" style="color:#ef4444!important"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>
    <main class="dashboard-main">
        <h1 style="font-size:1.5rem;font-weight:700;margin-bottom:24px">Manage Users</h1>
        <?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check"></i> <?= $msg ?></div><?php endif; ?>
        <div class="table-card">
            <div class="table-header">
                <h3><?= count($users) ?> Users</h3>
            </div>
            <table class="data-table">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Courses</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="badge badge-primary"><?= $u['role'] ?></span></td>
                    <td><?= $u['enrolled_count'] ?></td>
                    <td><span class="badge <?= $u['is_verified'] ? 'badge-success' : 'badge-warning' ?>"><?= $u['is_verified'] ? 'Verified' : 'Pending' ?></span></td>
                    <td style="font-size:.85rem;color:#64748b"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                    <td style="display:flex;gap:6px">
                        <a href="?toggle=<?= $u['id'] ?>" class="btn btn-outline btn-sm" title="Toggle verify"><i class="fas fa-toggle-on"></i></a>
                        <?php if ($u['id'] > 1): ?>
                        <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')" title="Delete"><i class="fas fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php include '../includes/footer.php'; ?>

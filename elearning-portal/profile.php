<?php
require_once 'includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/login.php');
$pageTitle = 'My Profile';
$db = getDB();
$uid = $_SESSION['user_id'];
$user = getCurrentUser();
$msg = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $newpass = $_POST['new_password'] ?? '';
    $curpass = $_POST['current_password'] ?? '';

    if (!$name) { $error = 'Name cannot be empty.'; }
    else {
        if ($newpass) {
            if (!password_verify($curpass, $user['password'])) {
                $error = 'Current password is incorrect.';
            } elseif (strlen($newpass) < 6) {
                $error = 'New password must be at least 6 characters.';
            } else {
                $hashed = password_hash($newpass, PASSWORD_BCRYPT);
                $db->prepare("UPDATE users SET name=?, password=? WHERE id=?")->bind_param('ssi', $name, $hashed, $uid);
                $db->query("UPDATE users SET name='".mysqli_real_escape_string($db, $name)."', password='".mysqli_real_escape_string($db, $hashed)."' WHERE id=$uid");
                $msg = 'Profile and password updated!';
            }
        } else {
            $upd = $db->prepare("UPDATE users SET name=? WHERE id=?");
            $upd->bind_param('si', $name, $uid);
            $upd->execute();
            $_SESSION['name'] = $name;
            $msg = 'Profile updated successfully!';
        }
    }
    $user = getCurrentUser();
}
?>
<?php include 'includes/header.php'; ?>
<div class="section">
    <div class="container" style="max-width:600px">
        <h1 style="font-size:1.8rem;font-weight:700;margin-bottom:24px">My Profile</h1>

        <?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check"></i> <?= $msg ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>

        <div class="table-card" style="padding:32px">
            <div style="text-align:center;margin-bottom:28px">
                <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#7c3aed);display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;margin:0 auto 12px">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <div style="font-size:1.1rem;font-weight:700"><?= htmlspecialchars($user['name']) ?></div>
                <div style="color:#64748b;font-size:.9rem"><?= htmlspecialchars($user['email']) ?></div>
                <span class="badge badge-primary" style="margin-top:8px"><?= ucfirst($user['role']) ?></span>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:#f8fafc;color:#64748b">
                </div>
                <hr style="margin:24px 0;border-color:#e2e8f0">
                <h4 style="margin-bottom:16px;font-size:1rem">Change Password (optional)</h4>
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" class="form-control" placeholder="Enter current password">
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Min 6 characters">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
            </form>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>

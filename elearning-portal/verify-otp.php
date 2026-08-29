<?php
require_once 'includes/config.php';
if (isLoggedIn()) redirect(SITE_URL . '/dashboard.php');
if (!isset($_SESSION['pending_email'])) redirect(SITE_URL . '/register.php');

$pageTitle = 'Verify OTP';
$error = $success = '';
$email = $_SESSION['pending_email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = sanitize($_POST['otp'] ?? '');
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND otp = ? AND otp_expiry > NOW() AND is_verified = 0");
    $stmt->bind_param('ss', $email, $otp);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user) {
        $db->prepare("UPDATE users SET is_verified=1, otp=NULL, otp_expiry=NULL WHERE id=?")->bind_param('i', $user['id']);
        $db->prepare("UPDATE users SET is_verified=1, otp=NULL WHERE id=?")->execute();
        $upd = $db->prepare("UPDATE users SET is_verified=1, otp=NULL WHERE id=?");
        $upd->bind_param('i', $user['id']);
        $upd->execute();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['profile_pic'] = $user['profile_pic'];
        unset($_SESSION['pending_email']);
        redirect(SITE_URL . '/dashboard.php?welcome=1');
    } else {
        $error = 'Invalid or expired OTP. Please try again.';
    }
}

// Resend OTP
if (isset($_GET['resend'])) {
    $db = getDB();
    $otp = generateOTP();
    $otp_expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    $stmt = $db->prepare("UPDATE users SET otp=?, otp_expiry=? WHERE email=?");
    $stmt->bind_param('sss', $otp, $otp_expiry, $email);
    $stmt->execute();
    sendOTP($email, $otp);
    $success = 'New OTP sent to your email!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-card" style="text-align:center">
        <div style="font-size:3rem;color:#4f46e5;margin-bottom:16px"><i class="fas fa-envelope-open-text"></i></div>
        <h2>Verify Your Email</h2>
        <p>We sent a 6-digit OTP to<br><strong><?= htmlspecialchars($email) ?></strong></p>
        <p style="font-size:.85rem;color:#f59e0b;margin-bottom:8px"><i class="fas fa-info-circle"></i> Demo: Check server error log for OTP</p>

        <?php if ($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check"></i> <?= $success ?></div><?php endif; ?>

        <form method="POST">
            <div class="otp-inputs">
                <input type="text" maxlength="1" pattern="[0-9]" required>
                <input type="text" maxlength="1" pattern="[0-9]" required>
                <input type="text" maxlength="1" pattern="[0-9]" required>
                <input type="text" maxlength="1" pattern="[0-9]" required>
                <input type="text" maxlength="1" pattern="[0-9]" required>
                <input type="text" maxlength="1" pattern="[0-9]" required>
            </div>
            <input type="hidden" name="otp" id="otpHidden">
            <button type="submit" class="btn btn-primary btn-block">Verify & Continue</button>
        </form>

        <p style="margin-top:20px;font-size:.9rem;color:#64748b">
            Didn't receive it? <a href="?resend=1" style="color:#4f46e5;font-weight:600">Resend OTP</a>
        </p>
        <p style="margin-top:10px;font-size:.85rem">
            <a href="register.php" style="color:#64748b">← Back to Register</a>
        </p>
    </div>
</div>
<script src="<?= SITE_URL ?>/js/main.js"></script>
</body>
</html>

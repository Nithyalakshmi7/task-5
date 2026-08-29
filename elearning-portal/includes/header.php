<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="<?= SITE_URL ?>/index.php" class="nav-brand">
            <i class="fas fa-graduation-cap"></i> EduLearn
        </a>
        <div class="nav-search" id="navSearchWrapper">
            <input type="text" id="globalSearch" placeholder="Search courses..." autocomplete="off">
            <i class="fas fa-search"></i>
            <div class="search-dropdown" id="searchDropdown"></div>
        </div>
        <div class="nav-links">
            <a href="<?= SITE_URL ?>/courses.php">Courses</a>
            <?php if (isLoggedIn()): ?>
                <a href="<?= SITE_URL ?>/dashboard.php">Dashboard</a>
                <?php if (isAdmin()): ?>
                    <a href="<?= SITE_URL ?>/admin/index.php">Admin</a>
                <?php endif; ?>
                <div class="nav-user-menu">
                    <img src="<?= SITE_URL ?>/<?= $_SESSION['profile_pic'] ?? 'assets/default-avatar.png' ?>" class="nav-avatar" alt="Profile">
                    <span><?= htmlspecialchars($_SESSION['name'] ?? 'User') ?></span>
                    <div class="dropdown-menu">
                        <a href="<?= SITE_URL ?>/profile.php"><i class="fas fa-user"></i> Profile</a>
                        <a href="<?= SITE_URL ?>/my-courses.php"><i class="fas fa-book"></i> My Courses</a>
                        <hr>
                        <a href="<?= SITE_URL ?>/php/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/login.php" class="btn btn-outline">Login</a>
                <a href="<?= SITE_URL ?>/register.php" class="btn btn-primary">Sign Up</a>
            <?php endif; ?>
        </div>
        <button class="nav-toggle" onclick="toggleNav()"><i class="fas fa-bars"></i></button>
    </div>
</nav>

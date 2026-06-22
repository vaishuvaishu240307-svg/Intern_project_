<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Automatically set theme based on cookie or default to dark
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'dark';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo htmlspecialchars($theme); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrust | Secure Financial Portal</title>
    <meta name="description" content="A secure and modern financial portal for all your banking needs.">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="container navbar glass">
        <a href="index.php" class="logo">
            <i class="fa-solid fa-shield-halved"></i> FinTrust
        </a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="payment.php">Transfer</a>
                <a href="logout.php" class="btn btn-outline" style="margin-left: 30px;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="login.php?action=register" class="btn btn-primary" style="margin-left: 30px;">Open Account</a>
            <?php endif; ?>
            
            <button class="theme-toggle" id="theme-toggle" aria-label="Toggle Theme">
                <i class="fa-solid <?php echo $theme === 'dark' ? 'fa-sun' : 'fa-moon'; ?>"></i>
            </button>
        </div>
    </div>
</header>

<main>

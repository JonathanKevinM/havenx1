<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'HavenX'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/havenX/assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="nav-left">
            <div class="menu-toggle" onclick="toggleMenu()">
                <span></span><span></span><span></span>
            </div>
            <div class="logo">HavenX</div>
        </div>
    </header>

    <div class="menu-overlay" id="menuOverlay" onclick="toggleMenu()"></div>
    <div class="side-menu" id="sideMenu">
        <div class="menu-header">
            <h2>Menu</h2>
            <button class="close-menu" onclick="toggleMenu()">✕</button>
        </div>
        <div class="menu-items">
            <?php if (isset($_SESSION['username'])): ?>
                <a href="#" id="logoutBtn">
                    <span>🚪</span> Logout
                </a>
            <?php else: ?>
                <a href="/havenX/login.php">
                    <span>🔐</span> Login
                </a>
            <?php endif; ?>
            <a href="/havenX/dashboard.php">📊 Dashboard</a>
            <a href="/havenX/profile.php">👤 Profile</a>
            <a href="/havenX/wallet.php">💳 Wallet</a>
        </div>
    </div>

    <main>
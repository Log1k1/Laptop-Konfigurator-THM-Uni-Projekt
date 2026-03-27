<?php
/*
 * Gemeinsame Top-Navigation für geschützte Seiten.
 */
$isLoggedIn = (session_status() === PHP_SESSION_ACTIVE) && !empty($_SESSION['user_id']);
?>
<header class="navbar">
    <div class="logo">
    <a href="dashboard.php">
        <img src="img/4.png" alt="Firmenlogo">
    </a>
</div>

    <nav class="nav-links">
        <a href="ueberuns.php">Über uns</a>
        <a href="angebote.php">Angebote</a>
        <a href="kontaktsupport.php">Kontakt / Support</a>
    </nav>

    <div class="user-area">
        <?php if ($isLoggedIn): ?>
            <a href="logout.php" class="auth-link">Logout</a>
        <?php else: ?>
            <a href="login.php" class="auth-link">Login</a>
        <?php endif; ?>
    </div>
</header>



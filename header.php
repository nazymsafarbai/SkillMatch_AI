
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION["user_id"]);
?>

<header class="header">
    <a href="index.php" class="logo">
        SkillMatch<span>AI</span>
    </a>

    <nav class="navigation">

        <a href="index.php"
           class="<?php echo $currentPage == 'index.php' ? 'active' : ''; ?>">
            Басты бет
        </a>

        <?php if ($isLoggedIn): ?>

            <a href="dashboard.php"
               class="<?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
                Жеке кабинет
            </a>

            <a href="logout.php" class="btn logout-link">
                Жүйеден шығу
            </a>

        <?php else: ?>

            <a href="register.php"
               class="<?php echo $currentPage == 'register.php' ? 'active' : ''; ?>">
                Тіркелу
            </a>

            <a href="login.php"
               class="<?php echo $currentPage == 'login.php' ? 'active' : ''; ?>">
                Кіру
            </a>

        <?php endif; ?>

    </nav>
</header>

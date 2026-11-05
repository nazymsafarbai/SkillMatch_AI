
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<header class="header">
    <a href="index.php" class="logo">
        SkillMatch<span>AI</span>
    </a>

    <nav class="navigation">
        <a href="index.php" class="<?php echo $currentPage == 'index.php' ? 'active' : ''; ?>">Басты бет</a>

        <a href="register.php" class="<?php echo $currentPage == 'register.php' ? 'active' : ''; ?>">Тіркелу</a>

        <a href="login.php" class="<?php echo $currentPage == 'login.php' ? 'active' : ''; ?>">Кіру</a>

        <a href="dashboard.php" class="<?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">Жеке кабинет</a>
    </nav>
</header>

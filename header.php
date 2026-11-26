
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'lang.php';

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
            <?php echo $t['home']; ?>
        </a>

        <?php if ($isLoggedIn): ?>

            <a href="dashboard.php"
               class="<?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
                <?php echo $t['dashboard']; ?>
            </a>

            <a href="logout.php" class="btn logout-link">
                <?php echo $t['logout']; ?>
            </a>

        <?php else: ?>

            <a href="register.php"
               class="<?php echo $currentPage == 'register.php' ? 'active' : ''; ?>">
                <?php echo $t['register']; ?>
            </a>

            <a href="login.php"
               class="<?php echo $currentPage == 'login.php' ? 'active' : ''; ?>">
                <?php echo $t['login']; ?>
            </a>

        <?php endif; ?>

        <div class="language-switcher">
            <a href="?lang=kk" class="<?php echo $lang == 'kk' ? 'selected' : ''; ?>">ҚАЗ</a>
            <a href="?lang=ru" class="<?php echo $lang == 'ru' ? 'selected' : ''; ?>">РУС</a>
            <a href="?lang=en" class="<?php echo $lang == 'en' ? 'selected' : ''; ?>">ENG</a>
        </div>

    </nav>
</header>

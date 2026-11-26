<?php
session_start();

require_once 'lang.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION["role"] ?? 'user';

$texts = [
    'kk' => [
        'page_title' => 'Жеке кабинет',
        'welcome_label' => 'ЖЕКЕ КАБИНЕТ',
        'welcome' => 'Қош келдіңіз,',
        'description' => 'Өзіңе сәйкес келетін мамандықтарды осы жерден іздей аласың.',
        'email' => 'Email:',
        'opportunities' => 'СЕНІҢ МҮМКІНДІКТЕРІҢ',
        'skills_title' => 'Қандай дағдыларың бар?',
        'career_direction' => 'МАНСАПТЫҚ БАҒЫТ',
        'search_title' => 'Мамандықтарды іздеу',
        'search_placeholder' => 'Мамандық атауын енгіз...',
        'search_button' => 'Іздеу',
        'not_found' => 'Мұндай мамандық табылмады.',
        'admin_title' => 'Әкімші панелі',
        'admin_description' => 'Сайттағы мамандықтарды басқару бөлімі.',
        'manage_careers' => 'Мамандықтарды басқару',
        'admin_role' => 'Әкімші',
        'user_role' => 'Пайдаланушы',
        'role' => 'Рөлі:'
    ],

    'ru' => [
        'page_title' => 'Личный кабинет',
        'welcome_label' => 'ЛИЧНЫЙ КАБИНЕТ',
        'welcome' => 'Добро пожаловать,',
        'description' => 'Здесь ты можешь найти профессии, которые тебе подходят.',
        'email' => 'Email:',
        'opportunities' => 'ТВОИ ВОЗМОЖНОСТИ',
        'skills_title' => 'Какие у тебя есть навыки?',
        'career_direction' => 'КАРЬЕРНОЕ НАПРАВЛЕНИЕ',
        'search_title' => 'Поиск профессий',
        'search_placeholder' => 'Введите название профессии...',
        'search_button' => 'Поиск',
        'not_found' => 'Такая профессия не найдена.',
        'admin_title' => 'Панель администратора',
        'admin_description' => 'Раздел управления профессиями на сайте.',
        'manage_careers' => 'Управление профессиями',
        'admin_role' => 'Администратор',
        'user_role' => 'Пользователь',
        'role' => 'Роль:'
    ],

    'en' => [
        'page_title' => 'Dashboard',
        'welcome_label' => 'DASHBOARD',
        'welcome' => 'Welcome,',
        'description' => 'You can search for careers that match your interests here.',
        'email' => 'Email:',
        'opportunities' => 'YOUR OPPORTUNITIES',
        'skills_title' => 'What skills do you have?',
        'career_direction' => 'CAREER DIRECTION',
        'search_title' => 'Search careers',
        'search_placeholder' => 'Enter a career name...',
        'search_button' => 'Search',
        'not_found' => 'No such career was found.',
        'admin_title' => 'Admin Panel',
        'admin_description' => 'Manage careers on the website.',
        'manage_careers' => 'Manage Careers',
        'admin_role' => 'Administrator',
        'user_role' => 'User',
        'role' => 'Role:'
    ]
];

$tr = $texts[$lang] ?? $texts['kk'];

$careers = [
    "Web Developer",
    "Data Analyst",
    "UI/UX Designer",
    "Python Developer",
    "Database Administrator"
];

$search = trim($_GET["search"] ?? "");
$results = [];

foreach ($careers as $career) {
    if ($search == "" || stripos($career, $search) !== false) {
        $results[] = $career;
    }
}

?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkillMatchAI — <?= htmlspecialchars($tr['page_title']) ?></title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="container">

    <section class="dashboard-welcome">

        <span class="small-label">
            <?= htmlspecialchars($tr['welcome_label']) ?>
        </span>

        <h1>
            <?= htmlspecialchars($tr['welcome']) ?>
            <?= htmlspecialchars($_SESSION["user_name"]) ?>!
        </h1>

        <p>
            <?= htmlspecialchars($tr['description']) ?>
        </p>

        <p>
            <?= htmlspecialchars($tr['email']) ?>
            <?= htmlspecialchars($_SESSION["user_email"]) ?>
        </p>

        <p>
            <strong><?= htmlspecialchars($tr['role']) ?></strong>

            <?php if ($role === 'admin'): ?>

                <span class="skill">
                    <?= htmlspecialchars($tr['admin_role']) ?>
                </span>

            <?php else: ?>

                <span class="skill">
                    <?= htmlspecialchars($tr['user_role']) ?>
                </span>

            <?php endif; ?>
        </p>

    </section>

    <?php if ($role === 'admin'): ?>

        <section class="section">

            <div class="section-heading">

                <span>ADMIN PANEL</span>

                <h2>
                    <?= htmlspecialchars($tr['admin_title']) ?>
                </h2>

            </div>

            <p>
                <?= htmlspecialchars($tr['admin_description']) ?>
            </p>

            <a href="careers.php" class="btn">
                <?= htmlspecialchars($tr['manage_careers']) ?>
            </a>

        </section>

    <?php endif; ?>

    <section>

        <div class="section-heading">

            <span><?= htmlspecialchars($tr['opportunities']) ?></span>

            <h2><?= htmlspecialchars($tr['skills_title']) ?></h2>

        </div>

        <div class="skill-list">

            <span class="skill">HTML</span>
            <span class="skill">CSS</span>
            <span class="skill">JavaScript</span>
            <span class="skill">Python</span>
            <span class="skill">SQL</span>

        </div>

    </section>

    <section class="section">

        <div class="section-heading">

            <span><?= htmlspecialchars($tr['career_direction']) ?></span>

            <h2><?= htmlspecialchars($tr['search_title']) ?></h2>

        </div>

        <form action="dashboard.php" method="GET" class="search-form">

            <input
                type="text"
                name="search"
                placeholder="<?= htmlspecialchars($tr['search_placeholder']) ?>"
                value="<?= htmlspecialchars($search) ?>"
            >

            <button type="submit" class="btn">
                <?= htmlspecialchars($tr['search_button']) ?>
            </button>

        </form>

        <?php if (count($results) > 0): ?>

            <?php foreach ($results as $career): ?>

                <div class="career-card">

                    <h3>
                        <?= htmlspecialchars($career) ?>
                    </h3>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>
                <?= htmlspecialchars($tr['not_found']) ?>
            </p>

        <?php endif; ?>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
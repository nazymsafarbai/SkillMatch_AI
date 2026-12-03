
<?php
session_start();

require_once 'lang.php';
require_once 'database.php';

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
        'admin_description' => 'Сайттағы мәліметтер мен мамандықтарды басқару.',
        'manage_careers' => 'Мамандықтарды басқару',
        'manage_applications' => 'Өтініштерді басқару',
        'admin_role' => 'Әкімші',
        'user_role' => 'Пайдаланушы',
        'role' => 'Рөлі:',
        'users_count' => 'Тіркелген пайдаланушылар',
        'careers_count' => 'Мамандықтар саны',
        'comments_count' => 'Пікірлер саны',
        'applications_count' => 'Өтініштер саны',
        'my_applications' => 'МЕНІҢ ӨТІНІШТЕРІМ',
        'my_applications_title' => 'Жіберген өтініштерім',
        'application_status' => 'Мәртебесі:',
        'application_date' => 'Жіберілген күні:',
        'no_applications' => 'Сіз әлі өтініш жібермедіңіз.'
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
        'admin_description' => 'Управление данными и профессиями сайта.',
        'manage_careers' => 'Управление профессиями',
        'manage_applications' => 'Управление заявками',
        'admin_role' => 'Администратор',
        'user_role' => 'Пользователь',
        'role' => 'Роль:',
        'users_count' => 'Зарегистрированные пользователи',
        'careers_count' => 'Количество профессий',
        'comments_count' => 'Количество комментариев',
        'applications_count' => 'Количество заявок',
        'my_applications' => 'МОИ ЗАЯВКИ',
        'my_applications_title' => 'Отправленные заявки',
        'application_status' => 'Статус:',
        'application_date' => 'Дата отправки:',
        'no_applications' => 'Вы ещё не отправляли заявки.'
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
        'admin_description' => 'Manage website data and careers.',
        'manage_careers' => 'Manage Careers',
        'manage_applications' => 'Manage Applications',
        'admin_role' => 'Administrator',
        'user_role' => 'User',
        'role' => 'Role:',
        'users_count' => 'Registered users',
        'careers_count' => 'Number of careers',
        'comments_count' => 'Number of comments',
        'applications_count' => 'Number of applications',
        'my_applications' => 'MY APPLICATIONS',
        'my_applications_title' => 'Submitted applications',
        'application_status' => 'Status:',
        'application_date' => 'Date submitted:',
        'no_applications' => 'You have not submitted any applications yet.'
    ]
];

$tr = $texts[$lang] ?? $texts['kk'];

// Пайдаланушының өтініштерін алу
$myApplications = [];

if ($role !== 'admin') {
    $stmt = $pdo->prepare("
        SELECT
            applications.id,
            applications.status,
            applications.created_at,
            careers.title AS career_title
        FROM applications
        JOIN careers ON applications.career_id = careers.id
        WHERE applications.user_id = ?
        ORDER BY applications.created_at DESC
    ");

    $stmt->execute([$_SESSION['user_id']]);
    $myApplications = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Әкімші статистикасы
$usersCount = 0;
$careersCount = 0;
$commentsCount = 0;
$applicationsCount = 0;

if ($role === 'admin') {
    try {
        $usersCount = (int) $pdo->query(
            "SELECT COUNT(*) FROM users"
        )->fetchColumn();

        $careersCount = (int) $pdo->query(
            "SELECT COUNT(*) FROM careers"
        )->fetchColumn();

        $commentsCount = (int) $pdo->query(
            "SELECT COUNT(*) FROM career_comments"
        )->fetchColumn();

        $applicationsCount = (int) $pdo->query(
            "SELECT COUNT(*) FROM applications"
        )->fetchColumn();

    } catch (PDOException $e) {
        // Қате болса, статистика 0 болып қалады.
    }
}

// Дағдылар тізімі
$skills = [
    'HTML', 'CSS', 'JavaScript', 'Python',
    'PHP', 'SQL', 'Java', 'C++',
    'Git', 'React', 'Figma', 'Excel'
];

// Мамандықтарды алу
$stmt = $pdo->query("SELECT title FROM careers ORDER BY id DESC");
$careers = $stmt->fetchAll(PDO::FETCH_COLUMN);

$search = trim($_GET["search"] ?? "");
$results = [];

foreach ($careers as $career) {
    if ($search === "" || stripos($career, $search) !== false) {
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

    <style>
        .admin-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin: 25px 0;
        }

        .admin-stat-card {
            background: #f5f6fc;
            border: 1px solid #e7e6f5;
            border-radius: 14px;
            padding: 20px;
            text-align: center;
        }

        .admin-stat-card h3 {
            font-size: 30px;
            color: #635bdb;
            margin: 10px 0;
        }

        .admin-stat-card p {
            margin: 0;
        }

        .admin-stat-icon {
            font-size: 26px;
        }

        .admin-actions .btn {
            text-decoration: none;
            display: inline-block;
        }

        .my-application-card {
            background: white;
            border: 1px solid #e7e6f5;
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .my-application-card h3 {
            color: #252746;
            margin-bottom: 12px;
        }

        .my-application-card p {
            margin: 10px 0;
        }
    </style>
</head>

<body>

<?php include 'includes/header.php'; ?>

<main class="container">

    <!-- Жеке кабинет -->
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

            <span class="skill">
                <?= htmlspecialchars(
                    $role === 'admin' ? $tr['admin_role'] : $tr['user_role']
                ) ?>
            </span>
        </p>

    </section>

    <!-- Әкімші панелі -->
    <?php if ($role === 'admin'): ?>

        <section class="section admin-panel">

            <div class="section-heading">
                <span>ADMIN PANEL</span>
                <h2><?= htmlspecialchars($tr['admin_title']) ?></h2>
            </div>

            <p>
                <?= htmlspecialchars($tr['admin_description']) ?>
            </p>

            <div class="admin-stats">

                <div class="admin-stat-card">
                    <span class="admin-stat-icon">👥</span>
                    <h3><?= $usersCount ?></h3>
                    <p><?= htmlspecialchars($tr['users_count']) ?></p>
                </div>

                <div class="admin-stat-card">
                    <span class="admin-stat-icon">💼</span>
                    <h3><?= $careersCount ?></h3>
                    <p><?= htmlspecialchars($tr['careers_count']) ?></p>
                </div>

                <div class="admin-stat-card">
                    <span class="admin-stat-icon">💬</span>
                    <h3><?= $commentsCount ?></h3>
                    <p><?= htmlspecialchars($tr['comments_count']) ?></p>
                </div>

                <div class="admin-stat-card">
                    <span class="admin-stat-icon">📩</span>
                    <h3><?= $applicationsCount ?></h3>
                    <p><?= htmlspecialchars($tr['applications_count']) ?></p>
                </div>

            </div>

            <div class="admin-actions">

                <a href="careers.php" class="btn">
                    <?= htmlspecialchars($tr['manage_careers']) ?>
                </a>

                <a href="applications.php" class="btn">
                    <?= htmlspecialchars($tr['manage_applications']) ?>
                </a>

            </div>

        </section>

    <?php endif; ?>


    <!-- Менің өтініштерім: тек пайдаланушыға -->
    <?php if ($role !== 'admin'): ?>

        <section class="section">

            <div class="section-heading">
                <span><?= htmlspecialchars($tr['my_applications']) ?></span>
                <h2><?= htmlspecialchars($tr['my_applications_title']) ?></h2>
            </div>

            <?php if (count($myApplications) > 0): ?>

                <?php foreach ($myApplications as $application): ?>

                    <div class="my-application-card">

                        <h3>
                            <?= htmlspecialchars($application['career_title']) ?>
                        </h3>

                        <p>
                            <strong><?= htmlspecialchars($tr['application_status']) ?></strong>

                            <span class="skill">
                                <?= htmlspecialchars($application['status']) ?>
                            </span>
                        </p>

                        <p>
                            <strong><?= htmlspecialchars($tr['application_date']) ?></strong>

                            <?= htmlspecialchars($application['created_at']) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p><?= htmlspecialchars($tr['no_applications']) ?></p>

            <?php endif; ?>

        </section>

    <?php endif; ?>


    <!-- Дағдылар -->
    <section class="section">

        <div class="section-heading">
            <span><?= htmlspecialchars($tr['opportunities']) ?></span>
            <h2><?= htmlspecialchars($tr['skills_title']) ?></h2>
        </div>

        <div class="skill-list">

            <?php foreach ($skills as $skill): ?>
                <span class="skill">
                    <?= htmlspecialchars($skill) ?>
                </span>
            <?php endforeach; ?>

        </div>

    </section>


    <!-- Мамандық іздеу -->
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
                    <h3><?= htmlspecialchars($career) ?></h3>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p><?= htmlspecialchars($tr['not_found']) ?></p>

        <?php endif; ?>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>

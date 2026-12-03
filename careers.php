
<?php
session_start();

require_once 'database.php';
require_once 'lang.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$isAdmin = (($_SESSION['role'] ?? 'user') === 'admin');

$pageText = [
    'kk' => [
        'title' => 'Мамандықтар',
        'subtitle' => 'Өзіңе сәйкес келетін мамандықты таңда.',
        'add_title' => 'Жаңа мамандық қосу',
        'career_name' => 'Мамандық атауы',
        'description' => 'Мамандық сипаттамасы',
        'skills' => 'Қажетті дағдылар',
        'add' => 'Мамандық қосу',
        'fill_all' => 'Барлық өрісті толтырыңыз!',
        'search' => 'Мамандықты іздеу...',
        'filter' => 'Дағды бойынша сүзу...',
        'newest' => 'Алдымен жаңалары',
        'oldest' => 'Алдымен ескілері',
        'search_btn' => 'Іздеу',
        'required_skills' => 'Қажетті дағдылар:',
        'edit' => 'Өңдеу',
        'delete' => 'Жою',
        'confirm_delete' => 'Бұл мамандықты жойғыңыз келе ме?',
        'comments' => 'Пікірлер',
        'no_comments' => 'Әзірге пікір жоқ.',
        'write_comment' => 'Осы мамандық туралы пікіріңді жаз...',
        'leave_comment' => 'Пікір қалдыру',
        'login_notice' => 'Пікір қалдыру үшін жүйеге кіріңіз.',
        'not_found' => 'Іздеу бойынша мамандық табылмады.',
        'previous' => 'Алдыңғы',
        'next' => 'Келесі',
        'apply' => 'Өтініш жіберу'
    ],

    'ru' => [
        'title' => 'Профессии',
        'subtitle' => 'Выбери профессию, которая тебе подходит.',
        'add_title' => 'Добавить новую профессию',
        'career_name' => 'Название профессии',
        'description' => 'Описание профессии',
        'skills' => 'Необходимые навыки',
        'add' => 'Добавить профессию',
        'fill_all' => 'Заполните все поля!',
        'search' => 'Поиск профессии...',
        'filter' => 'Фильтр по навыкам...',
        'newest' => 'Сначала новые',
        'oldest' => 'Сначала старые',
        'search_btn' => 'Поиск',
        'required_skills' => 'Необходимые навыки:',
        'edit' => 'Изменить',
        'delete' => 'Удалить',
        'confirm_delete' => 'Вы действительно хотите удалить эту профессию?',
        'comments' => 'Комментарии',
        'no_comments' => 'Пока нет комментариев.',
        'write_comment' => 'Напиши свой отзыв об этой профессии...',
        'leave_comment' => 'Оставить комментарий',
        'login_notice' => 'Войдите в систему, чтобы оставить комментарий.',
        'not_found' => 'По вашему запросу профессии не найдены.',
        'previous' => 'Назад',
        'next' => 'Далее',
        'apply' => 'Отправить заявку'
    ],

    'en' => [
        'title' => 'Careers',
        'subtitle' => 'Choose a career that suits you.',
        'add_title' => 'Add a new career',
        'career_name' => 'Career title',
        'description' => 'Career description',
        'skills' => 'Required skills',
        'add' => 'Add career',
        'fill_all' => 'Please fill in all fields!',
        'search' => 'Search for a career...',
        'filter' => 'Filter by skills...',
        'newest' => 'Newest first',
        'oldest' => 'Oldest first',
        'search_btn' => 'Search',
        'required_skills' => 'Required skills:',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'confirm_delete' => 'Are you sure you want to delete this career?',
        'comments' => 'Comments',
        'no_comments' => 'No comments yet.',
        'write_comment' => 'Write your comment about this career...',
        'leave_comment' => 'Leave a comment',
        'login_notice' => 'Please log in to leave a comment.',
        'not_found' => 'No careers found for your search.',
        'previous' => 'Previous',
        'next' => 'Next',
        'apply' => 'Send application'
    ]
];

$ct = $pageText[$lang] ?? $pageText['kk'];

$message = "";

// Жаңа мамандық қосу тек әкімшіге рұқсат
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_career"])) {

    if (!$isAdmin) {
        header("Location: careers.php");
        exit;
    }

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $skills = trim($_POST["skills"] ?? "");

    if ($title !== "" && $description !== "" && $skills !== "") {

        $sql = "INSERT INTO careers (title, description, skills)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $description, $skills]);

        header("Location: careers.php");
        exit;

    } else {
        $message = $ct['fill_all'];
    }
}

// Іздеу
$search = trim($_GET['search'] ?? '');

// Дағды бойынша сүзу
$filter = trim($_GET['filter'] ?? '');

// Сұрыптау
$sort = $_GET['sort'] ?? 'newest';
$orderBy = ($sort === 'oldest') ? 'ASC' : 'DESC';

// SQL сұранысы
$sql = "SELECT * FROM careers WHERE 1=1";
$params = [];

if ($search !== "") {
    $sql .= " AND (title LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($filter !== "") {
    $sql .= " AND skills LIKE ?";
    $params[] = "%$filter%";
}

// Жалпы мамандық саны
$countSql = "SELECT COUNT(*) FROM careers WHERE 1=1";
$countParams = [];

if ($search !== "") {
    $countSql .= " AND (title LIKE ? OR description LIKE ?)";
    $countParams[] = "%$search%";
    $countParams[] = "%$search%";
}

if ($filter !== "") {
    $countSql .= " AND skills LIKE ?";
    $countParams[] = "%$filter%";
}

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($countParams);
$totalCareers = (int)$countStmt->fetchColumn();

// Пагинация
$perPage = 4;
$totalPages = max(1, (int)ceil($totalCareers / $perPage));

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = ($page && $page > 0) ? $page : 1;
$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Мамандықтарды шығару
$sql .= " ORDER BY id $orderBy LIMIT $perPage OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$careers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Пагинация кезінде сүзгілерді сақтау
$queryString = http_build_query([
    'search' => $search,
    'filter' => $filter,
    'sort' => $sort
]);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($ct['title']) ?> | SkillMatchAI</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .careers-section {
            padding: 35px 0;
        }

        .careers-form {
            max-width: 480px;
            width: 100%;
            margin: 25px auto 35px;
        }

        .careers-form h3 {
            margin-bottom: 20px;
        }

        .careers-form button {
            width: 100%;
        }

        .search-box {
            background: white;
            padding: 22px;
            border-radius: 16px;
            margin: 25px 0;
            box-shadow: 0 5px 20px #20204410;
        }

        .search-box form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 12px;
            align-items: center;
        }

        .search-box input,
        .search-box select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 9px;
            box-sizing: border-box;
        }

        .search-box button {
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            background: #635bdb;
            color: white;
            cursor: pointer;
        }

        .career-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .career-card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 20px #20204410;
        }

        .career-card h3 {
            margin-bottom: 12px;
            color: #202044;
        }

        .career-card p {
            color: #77778d;
            margin-bottom: 12px;
        }

        .career-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
            flex-wrap: wrap;
        }

        .career-actions form {
            margin: 0;
        }

        .delete-btn {
            padding: 12px 22px;
            border: none;
            border-radius: 10px;
            background: #ffe8e8;
            color: #c0392b;
            font-weight: 600;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: #ffd6d6;
        }

        .apply-btn {
            display: inline-block;
            margin-top: 8px;
            padding: 12px 20px;
            background: #635bdb;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.2s;
        }

        .apply-btn:hover {
            background: #5048c5;
            transform: translateY(-2px);
        }

        .comments-section {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #eee;
        }

        .comments-section h4 {
            margin-bottom: 15px;
            color: #202044;
        }

        .comment-item {
            background: #f7f7fc;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .comment-item p {
            margin: 8px 0;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .comment-item small {
            color: #999;
        }

        .comments-section textarea {
            width: 100%;
            min-height: 80px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            resize: vertical;
            box-sizing: border-box;
            margin-bottom: 10px;
            font-family: inherit;
        }

        .comments-section button {
            cursor: pointer;
        }

        .login-notice {
            color: #77778d;
            margin-top: 12px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 35px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 10px 16px;
            border-radius: 9px;
            text-decoration: none;
            background: white;
            color: #635bdb;
            border: 1px solid #ddd;
        }

        .pagination .active {
            background: #635bdb;
            color: white;
        }

        @media (max-width: 800px) {
            .search-box form {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 700px) {
            .career-grid {
                grid-template-columns: 1fr;
            }

            .search-box form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<?php include 'includes/header.php'; ?>

<main class="container">

    <section class="careers-section">

        <div class="section-heading">
            <span>SKILLMATCHAI</span>
            <h2><?= htmlspecialchars($ct['title']) ?></h2>
            <p><?= htmlspecialchars($ct['subtitle']) ?></p>
        </div>

        <!-- Мамандық қосу тек әкімшіге көрінеді -->
        <?php if ($isAdmin): ?>

            <div class="form-box careers-form">

                <h3><?= htmlspecialchars($ct['add_title']) ?></h3>

                <?php if ($message): ?>
                    <p class="message error">
                        <?= htmlspecialchars($message) ?>
                    </p>
                <?php endif; ?>

                <form method="POST">

                    <input
                        type="text"
                        name="title"
                        placeholder="<?= htmlspecialchars($ct['career_name']) ?>"
                        required
                    >

                    <input
                        type="text"
                        name="description"
                        placeholder="<?= htmlspecialchars($ct['description']) ?>"
                        required
                    >

                    <input
                        type="text"
                        name="skills"
                        placeholder="<?= htmlspecialchars($ct['skills']) ?>"
                        required
                    >

                    <button type="submit" name="add_career" class="btn">
                        + <?= htmlspecialchars($ct['add']) ?>
                    </button>

                </form>
            </div>

        <?php endif; ?>

        <!-- Іздеу, сүзу және сұрыптау -->
        <div class="search-box">

            <form method="GET">

                <input
                    type="text"
                    name="search"
                    placeholder="<?= htmlspecialchars($ct['search']) ?>"
                    value="<?= htmlspecialchars($search) ?>"
                >

                <input
                    type="text"
                    name="filter"
                    placeholder="<?= htmlspecialchars($ct['filter']) ?>"
                    value="<?= htmlspecialchars($filter) ?>"
                >

                <select name="sort">
                    <option value="newest" <?= $sort === "newest" ? "selected" : "" ?>>
                        <?= htmlspecialchars($ct['newest']) ?>
                    </option>

                    <option value="oldest" <?= $sort === "oldest" ? "selected" : "" ?>>
                        <?= htmlspecialchars($ct['oldest']) ?>
                    </option>
                </select>

                <button type="submit">
                    <?= htmlspecialchars($ct['search_btn']) ?>
                </button>

            </form>
        </div>

        <!-- Мамандықтар тізімі -->
        <div class="career-grid">

            <?php foreach ($careers as $career): ?>

                <div class="career-card">

                    <h3><?= htmlspecialchars($career['title']) ?></h3>

                    <p><?= htmlspecialchars($career['description']) ?></p>

                    <p>
                        <strong><?= htmlspecialchars($ct['required_skills']) ?></strong><br>
                        <?= htmlspecialchars($career['skills']) ?>
                    </p>

                    <!-- Өтініш жіберу батырмасы -->
                    <a
                        href="apply.php?career_id=<?= (int)$career['id'] ?>"
                        class="apply-btn"
                    >
                        <?= htmlspecialchars($ct['apply']) ?>
                    </a>

                    <!-- Өңдеу және жою тек әкімшіге -->
                    <?php if ($isAdmin): ?>

                        <div class="career-actions">

                            <a
                                href="edit_career.php?id=<?= (int)$career['id'] ?>"
                                class="btn"
                            >
                                <?= htmlspecialchars($ct['edit']) ?>
                            </a>

                            <form
                                action="delete_career.php"
                                method="POST"
                                onsubmit="return confirm('<?= htmlspecialchars($ct['confirm_delete'], ENT_QUOTES) ?>');"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$career['id'] ?>"
                                >

                                <button type="submit" class="delete-btn">
                                    <?= htmlspecialchars($ct['delete']) ?>
                                </button>

                            </form>

                        </div>

                    <?php endif; ?>

                    <!-- Пікірлерді алу -->
                    <?php
                    $commentStmt = $pdo->prepare("
                        SELECT career_comments.*, users.name
                        FROM career_comments
                        JOIN users ON career_comments.user_id = users.id
                        WHERE career_comments.career_id = ?
                        ORDER BY career_comments.created_at DESC
                    ");

                    $commentStmt->execute([$career['id']]);
                    $comments = $commentStmt->fetchAll(PDO::FETCH_ASSOC);
                    ?>

                    <div class="comments-section">

                        <h4><?= htmlspecialchars($ct['comments']) ?></h4>

                        <?php if (!empty($comments)): ?>

                            <?php foreach ($comments as $item): ?>

                                <div class="comment-item">

                                    <strong>
                                        <?= htmlspecialchars($item['name']) ?>
                                    </strong>

                                    <p>
                                        <?= nl2br(htmlspecialchars($item['comment'])) ?>
                                    </p>

                                    <small>
                                        <?= htmlspecialchars($item['created_at']) ?>
                                    </small>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <p><?= htmlspecialchars($ct['no_comments']) ?></p>

                        <?php endif; ?>

                        <!-- Пікір қалдыру формасы -->
                        <form action="add_comment.php" method="POST">

                            <input
                                type="hidden"
                                name="career_id"
                                value="<?= (int)$career['id'] ?>"
                            >

                            <textarea
                                name="comment"
                                placeholder="<?= htmlspecialchars($ct['write_comment']) ?>"
                                maxlength="2000"
                                required
                            ></textarea>

                            <button type="submit" class="btn">
                                <?= htmlspecialchars($ct['leave_comment']) ?>
                            </button>

                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <?php if (empty($careers)): ?>

            <p style="text-align:center; margin-top:30px;">
                <?= htmlspecialchars($ct['not_found']) ?>
            </p>

        <?php endif; ?>

        <!-- Пагинация -->
        <?php if ($totalPages > 1): ?>

            <div class="pagination">

                <?php if ($page > 1): ?>
                    <a href="?<?= htmlspecialchars($queryString) ?>&page=<?= $page - 1 ?>">
                        <?= htmlspecialchars($ct['previous']) ?>
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <?php if ($i === $page): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?<?= htmlspecialchars($queryString) ?>&page=<?= $i ?>">
                            <?= $i ?>
                        </a>
                    <?php endif; ?>

                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?<?= htmlspecialchars($queryString) ?>&page=<?= $page + 1 ?>">
                        <?= htmlspecialchars($ct['next']) ?>
                    </a>
                <?php endif; ?>

            </div>

        <?php endif; ?>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>

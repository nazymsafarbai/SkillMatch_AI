
<?php
session_start();

require_once 'database.php';
require_once 'lang.php';

// Жүйеге кіргенін тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Тек әкімшіге рұқсат беру
if (($_SESSION['role'] ?? 'user') !== 'admin') {
    header("Location: careers.php");
    exit;
}

// Мамандық ID нөмірін тексеру
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: careers.php");
    exit;
}

// Мамандықты мәліметтер базасынан алу
$stmt = $pdo->prepare("SELECT * FROM careers WHERE id = ?");
$stmt->execute([$id]);

$career = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$career) {
    header("Location: careers.php");
    exit;
}

// Үш тілдегі мәтіндер
$texts = [
    'kk' => [
        'title' => 'Мамандықты өңдеу',
        'career_name' => 'Мамандық атауы',
        'description' => 'Сипаттамасы',
        'skills' => 'Қажетті дағдылар',
        'save' => 'Өзгерістерді сақтау',
        'back' => 'Артқа қайту',
        'error' => 'Барлық өрісті толтырыңыз!'
    ],

    'ru' => [
        'title' => 'Редактирование профессии',
        'career_name' => 'Название профессии',
        'description' => 'Описание',
        'skills' => 'Необходимые навыки',
        'save' => 'Сохранить изменения',
        'back' => 'Вернуться назад',
        'error' => 'Заполните все поля!'
    ],

    'en' => [
        'title' => 'Edit Career',
        'career_name' => 'Career name',
        'description' => 'Description',
        'skills' => 'Required skills',
        'save' => 'Save changes',
        'back' => 'Go back',
        'error' => 'Please fill in all fields!'
    ]
];

$tr = $texts[$lang] ?? $texts['kk'];

$message = "";

// Мамандық мәліметтерін жаңарту
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $skills = trim($_POST["skills"] ?? "");

    if ($title !== "" && $description !== "" && $skills !== "") {

        $sql = "UPDATE careers
                SET title = ?, description = ?, skills = ?
                WHERE id = ?";

        $update = $pdo->prepare($sql);
        $update->execute([
            $title,
            $description,
            $skills,
            $id
        ]);

        header("Location: careers.php");
        exit;

    } else {
        $message = $tr['error'];
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($tr['title']); ?></title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'includes/header.php'; ?>

<main class="container">

    <section class="form-page">

        <div class="form-box">

            <h2 class="form-heading">
                <?php echo htmlspecialchars($tr['title']); ?>
            </h2>

            <?php if ($message): ?>

                <p class="message error">
                    <?= htmlspecialchars($message) ?>
                </p>

            <?php endif; ?>

            <form method="POST">

                <input
                    type="text"
                    name="title"
                    value="<?= htmlspecialchars($career['title']) ?>"
                    placeholder="<?= htmlspecialchars($tr['career_name']) ?>"
                    required
                >

                <input
                    type="text"
                    name="description"
                    value="<?= htmlspecialchars($career['description']) ?>"
                    placeholder="<?= htmlspecialchars($tr['description']) ?>"
                    required
                >

                <input
                    type="text"
                    name="skills"
                    value="<?= htmlspecialchars($career['skills']) ?>"
                    placeholder="<?= htmlspecialchars($tr['skills']) ?>"
                    required
                >

                <button type="submit" class="btn">
                    <?php echo htmlspecialchars($tr['save']); ?>
                </button>

            </form>

            <p class="form-bottom">

                <a href="careers.php">
                    <?php echo htmlspecialchars($tr['back']); ?>
                </a>

            </p>

        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>

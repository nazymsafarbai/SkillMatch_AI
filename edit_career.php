
<?php
session_start();

require_once 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: careers.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM careers WHERE id = ?");
$stmt->execute([$id]);

$career = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$career) {
    header("Location: careers.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $skills = trim($_POST["skills"] ?? "");

    if ($title !== "" && $description !== "" && $skills !== "") {
        $sql = "UPDATE careers
                SET title = ?, description = ?, skills = ?
                WHERE id = ?";

        $update = $pdo->prepare($sql);
        $update->execute([$title, $description, $skills, $id]);

        header("Location: careers.php");
        exit;
    } else {
        $message = "Барлық өрісті толтырыңыз!";
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мамандықты өңдеу</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="container">
    <section class="form-page">
        <div class="form-box">

            <h2 class="form-heading">Мамандықты өңдеу</h2>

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
                    placeholder="Мамандық атауы"
                    required
                >

                <input
                    type="text"
                    name="description"
                    value="<?= htmlspecialchars($career['description']) ?>"
                    placeholder="Сипаттамасы"
                    required
                >

                <input
                    type="text"
                    name="skills"
                    value="<?= htmlspecialchars($career['skills']) ?>"
                    placeholder="Қажетті дағдылар"
                    required
                >

                <button type="submit" class="btn">
                    Өзгерістерді сақтау
                </button>
            </form>

            <p class="form-bottom">
                <a href="careers.php">Артқа қайту</a>
            </p>

        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>

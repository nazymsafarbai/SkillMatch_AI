
<?php
session_start();

require_once 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_career"])) {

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
        $message = "Барлық өрісті толтырыңыз!";
    }
}

$stmt = $pdo->query("SELECT * FROM careers ORDER BY id DESC");
$careers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Мамандықтар | SkillMatchAI</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .careers-section {
            padding: 55px 0;
        }

        .careers-form {
            max-width: 480px;
            width: 100%;
            margin: 35px auto 50px;
        }

        .careers-form h3 {
            margin-bottom: 20px;
        }

        .careers-form button {
            width: 100%;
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

        @media (max-width: 700px) {
            .career-grid {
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
            <h2>Мамандықтар</h2>
            <p>Өзіңе сәйкес келетін мамандықты таңда.</p>
        </div>

        <!-- Жаңа мамандық қосу -->

        <div class="form-box careers-form">

            <h3>Жаңа мамандық қосу</h3>

            <?php if ($message): ?>
                <p class="message error">
                    <?= htmlspecialchars($message) ?>
                </p>
            <?php endif; ?>

            <form method="POST">

                <input
                    type="text"
                    name="title"
                    placeholder="Мамандық атауы"
                    required
                >

                <input
                    type="text"
                    name="description"
                    placeholder="Мамандық сипаттамасы"
                    required
                >

                <input
                    type="text"
                    name="skills"
                    placeholder="Қажетті дағдылар"
                    required
                >

                <button type="submit" name="add_career" class="btn">
                    + Мамандық қосу
                </button>

            </form>
        </div>

        <!-- Мамандықтар тізімі -->

        <div class="career-grid">

            <?php foreach ($careers as $career): ?>

                <div class="career-card">

                    <h3>
                        <?= htmlspecialchars($career['title']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($career['description']) ?>
                    </p>

                    <p>
                        <strong>Қажетті дағдылар:</strong><br>
                        <?= htmlspecialchars($career['skills']) ?>
                    </p>

                    <div class="career-actions">

                        <!-- Өңдеу -->

                        <a
                            href="edit_career.php?id=<?= (int)$career['id'] ?>"
                            class="btn"
                        >
                            Өңдеу
                        </a>

                        <!-- Жою -->

                        <form
                            action="delete_career.php"
                            method="POST"
                            onsubmit="return confirm('Бұл мамандықты жойғыңыз келе ме?');"
                        >

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int)$career['id'] ?>"
                            >

                            <button type="submit" class="delete-btn">
                                Жою
                            </button>

                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <?php if (empty($careers)): ?>
            <p style="text-align:center; margin-top:30px;">
                Әзірге мамандықтар қосылмаған.
            </p>
        <?php endif; ?>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>

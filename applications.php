
<?php
session_start();

require_once 'database.php';
require_once 'lang.php';

// Тек әкімші кіре алады
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 'user') !== 'admin') {
    header("Location: login.php");
    exit;
}

// Өтініш мәртебесін өзгерту
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $applicationId = filter_input(INPUT_POST, 'application_id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';

    $allowedStatuses = ['Жаңа', 'Қаралуда', 'Қабылданды', 'Қабылданбады'];

    if ($applicationId && in_array($status, $allowedStatuses, true)) {
        $stmt = $pdo->prepare(
            "UPDATE applications SET status = ? WHERE id = ?"
        );
        $stmt->execute([$status, $applicationId]);
    }

    header("Location: applications.php");
    exit;
}

// Барлық өтініштерді алу
$stmt = $pdo->query("
    SELECT
        applications.*,
        users.name AS user_name,
        careers.title AS career_title
    FROM applications
    JOIN users ON applications.user_id = users.id
    JOIN careers ON applications.career_id = careers.id
    ORDER BY applications.created_at DESC
");

$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Өтініштерді басқару | SkillMatchAI</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .applications-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .application-card {
            background: white;
            border: 1px solid #e5e5f0;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .application-card h3 {
            color: #252746;
            margin-bottom: 12px;
        }

        .application-card p {
            margin: 8px 0;
            color: #555;
        }

        .status-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .status-form select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .status-form button {
            background: #635bdb;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #635bdb;
            text-decoration: none;
        }

        .empty-message {
            padding: 25px;
            background: white;
            border-radius: 12px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="applications-container">

    <a href="dashboard.php" class="back-link">
        ← Жеке кабинетке оралу
    </a>

    <h1>Пайдаланушылардың өтініштері</h1>
    <p>Жіберілген өтініштерді қарап, олардың мәртебесін басқарыңыз.</p>

    <?php if (count($applications) === 0): ?>

        <div class="empty-message">
            Әзірге өтініштер жоқ.
        </div>

    <?php else: ?>

        <?php foreach ($applications as $application): ?>

            <div class="application-card">

                <h3>
                    <?= htmlspecialchars($application['career_title']) ?>
                </h3>

                <p>
                    <strong>Аты-жөні:</strong>
                    <?= htmlspecialchars($application['full_name']) ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= htmlspecialchars($application['email']) ?>
                </p>

                <p>
                    <strong>Пайдаланушы:</strong>
                    <?= htmlspecialchars($application['user_name']) ?>
                </p>

                <p>
                    <strong>Хабарлама:</strong><br>
                    <?= nl2br(htmlspecialchars($application['message'])) ?>
                </p>

                <p>
                    <strong>Жіберілген уақыты:</strong>
                    <?= htmlspecialchars($application['created_at']) ?>
                </p>

                <p>
                    <strong>Қазіргі мәртебесі:</strong>
                    <?= htmlspecialchars($application['status']) ?>
                </p>

                <form method="POST" class="status-form">

                    <input
                        type="hidden"
                        name="application_id"
                        value="<?= (int)$application['id'] ?>"
                    >

                    <select name="status" required>
                        <option value="Жаңа"
                            <?= $application['status'] === 'Жаңа' ? 'selected' : '' ?>>
                            Жаңа
                        </option>

                        <option value="Қаралуда"
                            <?= $application['status'] === 'Қаралуда' ? 'selected' : '' ?>>
                            Қаралуда
                        </option>

                        <option value="Қабылданды"
                            <?= $application['status'] === 'Қабылданды' ? 'selected' : '' ?>>
                            Қабылданды
                        </option>

                        <option value="Қабылданбады"
                            <?= $application['status'] === 'Қабылданбады' ? 'selected' : '' ?>>
                            Қабылданбады
                        </option>
                    </select>

                    <button type="submit" name="update_status">
                        Мәртебені сақтау
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>

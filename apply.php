
<?php
session_start();

require_once 'database.php';
require_once 'lang.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$careerId = filter_input(INPUT_GET, 'career_id', FILTER_VALIDATE_INT);
$error = '';
$success = '';

$fullName = $_SESSION['user_name'] ?? '';
$email = $_SESSION['user_email'] ?? '';
$message = '';

if (!$careerId || $careerId < 1) {
    exit('Мамандық таңдалмаған.');
}

// Таңдалған мамандықты алу
$stmt = $pdo->prepare("SELECT id, title FROM careers WHERE id = ?");
$stmt->execute([$careerId]);
$career = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$career) {
    exit('Мамандық табылмады.');
}

// Өтінішті жіберу
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (
        $fullName === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $message === ''
    ) {
        $error = 'Барлық өрісті дұрыс толтырыңыз.';
    } elseif (mb_strlen($message, 'UTF-8') > 2000) {
        $error = 'Хабарлама 2000 таңбадан аспауы керек.';
    } else {

        $stmt = $pdo->prepare("
            INSERT INTO applications
            (user_id, career_id, full_name, email, message)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $_SESSION['user_id'],
            $careerId,
            $fullName,
            $email,
            $message
        ]);

        $success = 'Өтінішіңіз сәтті жіберілді!';
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkillMatchAI — Өтініш жіберу</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .application-section {
            max-width: 900px;
            margin: 45px auto;
            padding: 20px;
        }

        .application-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .application-heading span {
            color: #7165e3;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .application-heading h1 {
            color: #252746;
            font-size: 32px;
            margin-top: 12px;
        }

        .application-card {
            background: #ffffff;
            padding: 35px;
            border-radius: 20px;
            border: 1px solid #e8e7f2;
            box-shadow: 0 8px 30px rgba(37, 39, 70, 0.06);
        }

        .selected-career {
            background: #f5f6fc;
            border: 1px solid #e7e6f5;
            padding: 20px;
            border-radius: 13px;
            margin-bottom: 28px;
        }

        .selected-career p {
            color: #686980;
            margin-bottom: 8px;
        }

        .selected-career h3 {
            color: #252746;
            font-size: 21px;
        }

        .application-form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .application-form label {
            display: block;
            color: #252746;
            font-size: 15px;
            font-weight: 600;
            margin-top: 12px;
        }

        .application-form input,
        .application-form textarea {
            display: block;
            width: 100%;
            box-sizing: border-box;
            padding: 15px 16px;
            border: 1px solid #dedeea;
            border-radius: 10px;
            background: #fafaff;
            color: #252746;
            font-size: 15px;
            font-family: inherit;
            outline: none;
            transition: 0.2s;
        }

        .application-form input:focus,
        .application-form textarea:focus {
            border-color: #7165e3;
            box-shadow: 0 0 0 3px rgba(113, 101, 227, 0.12);
        }

        .application-form textarea {
            min-height: 140px;
            resize: vertical;
        }

        .application-form button {
            width: 100%;
            padding: 16px;
            margin-top: 18px;
            border: none;
            border-radius: 11px;
            background: #7165e3;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .application-form button:hover {
            background: #5d52ce;
            transform: translateY(-2px);
        }

        .application-error {
            background: #fff0f0;
            color: #c0392b;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .application-success {
            background: #f1f9f3;
            border: 1px solid #d6eedb;
            padding: 25px;
            border-radius: 14px;
            text-align: center;
        }

        .application-success h3 {
            color: #287a42;
            margin-bottom: 12px;
        }

        .application-success p {
            margin-bottom: 20px;
        }

        .application-back {
            display: inline-block;
            text-decoration: none;
            color: #7165e3;
            font-weight: 600;
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            .application-section {
                padding: 10px;
                margin: 25px auto;
            }

            .application-card {
                padding: 20px;
            }

            .application-heading h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<?php include 'includes/header.php'; ?>

<main class="container">

    <section class="application-section">

        <div class="application-heading">
            <span>CAREER APPLICATION</span>
            <h1>Жұмысқа өтініш жіберу</h1>
        </div>

        <div class="application-card">

            <div class="selected-career">
                <p>Таңдалған мамандық:</p>
                <h3><?= htmlspecialchars($career['title']) ?></h3>
            </div>

            <?php if ($error): ?>

                <div class="application-error">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>

            <?php if ($success): ?>

                <div class="application-success">
                    <h3>✓ <?= htmlspecialchars($success) ?></h3>

                    <p>
                        Әкімші өтінішіңізді қарап шығады.
                        Мәртебесін жеке кабинетіңізден көре аласыз.
                    </p>

                    <a href="dashboard.php" class="btn">
                        Жеке кабинетке өту
                    </a>
                </div>

            <?php else: ?>

                <form
                    method="POST"
                    action="apply.php?career_id=<?= (int)$careerId ?>"
                    class="application-form"
                >

                    <label for="full_name">Аты-жөніңіз</label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="<?= htmlspecialchars($fullName) ?>"
                        maxlength="150"
                        placeholder="Аты-жөніңізді енгізіңіз"
                        required
                    >

                    <label for="email">Email мекенжайы</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($email) ?>"
                        maxlength="150"
                        placeholder="example@gmail.com"
                        required
                    >

                    <label for="message">
                        Өзіңіз туралы қысқаша жазыңыз
                    </label>

                    <textarea
                        id="message"
                        name="message"
                        maxlength="2000"
                        placeholder="Біліміңіз, дағдыларыңыз және тәжірибеңіз туралы жазыңыз..."
                        required
                    ><?= htmlspecialchars($message) ?></textarea>

                    <button type="submit">
                        Өтініш жіберу
                    </button>

                </form>

            <?php endif; ?>

            <a href="careers.php" class="application-back">
                ← Мамандықтарға оралу
            </a>

        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>

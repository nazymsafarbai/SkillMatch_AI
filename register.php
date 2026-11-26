<?php
session_start();

require_once 'database.php';
require_once 'lang.php';

$message = "";
$messageType = "";

$name = "";
$email = "";

$texts = [
    'kk' => [
        'title' => 'Тіркелу',
        'subtitle' => 'Өз болашағыңа алғашқы қадамыңды жаса!',
        'name' => 'Аты-жөнің',
        'name_placeholder' => 'Атыңды енгіз',
        'email' => 'Email',
        'password' => 'Құпиясөз',
        'password_placeholder' => 'Кемінде 6 таңба',
        'confirm_password' => 'Құпиясөзді қайтала',
        'confirm_placeholder' => 'Құпиясөзді қайтала',
        'submit' => 'Тіркелу',
        'have_account' => 'Аккаунтың бар ма?',
        'login' => 'Кіру',
        'empty' => 'Барлық өрістерді толтырыңыз!',
        'invalid_email' => 'Email мекенжайын дұрыс енгізіңіз!',
        'short_password' => 'Құпиясөз кемінде 6 таңбадан тұруы керек!',
        'password_mismatch' => 'Құпиясөздер сәйкес келмейді!',
        'email_exists' => 'Бұл email бұрын тіркелген!',
        'error' => 'Тіркелу кезінде қате пайда болды!'
    ],

    'ru' => [
        'title' => 'Регистрация',
        'subtitle' => 'Сделай первый шаг к своему будущему!',
        'name' => 'Имя и фамилия',
        'name_placeholder' => 'Введите свое имя',
        'email' => 'Email',
        'password' => 'Пароль',
        'password_placeholder' => 'Минимум 6 символов',
        'confirm_password' => 'Повторите пароль',
        'confirm_placeholder' => 'Повторите пароль',
        'submit' => 'Зарегистрироваться',
        'have_account' => 'Уже есть аккаунт?',
        'login' => 'Войти',
        'empty' => 'Заполните все поля!',
        'invalid_email' => 'Введите правильный email!',
        'short_password' => 'Пароль должен содержать не менее 6 символов!',
        'password_mismatch' => 'Пароли не совпадают!',
        'email_exists' => 'Этот email уже зарегистрирован!',
        'error' => 'Произошла ошибка при регистрации!'
    ],

    'en' => [
        'title' => 'Register',
        'subtitle' => 'Take the first step towards your future!',
        'name' => 'Full name',
        'name_placeholder' => 'Enter your name',
        'email' => 'Email',
        'password' => 'Password',
        'password_placeholder' => 'At least 6 characters',
        'confirm_password' => 'Confirm password',
        'confirm_placeholder' => 'Repeat your password',
        'submit' => 'Register',
        'have_account' => 'Already have an account?',
        'login' => 'Log in',
        'empty' => 'Please fill in all fields!',
        'invalid_email' => 'Please enter a valid email address!',
        'short_password' => 'Password must contain at least 6 characters!',
        'password_mismatch' => 'Passwords do not match!',
        'email_exists' => 'This email is already registered!',
        'error' => 'An error occurred during registration!'
    ]
];

$tr = $texts[$lang] ?? $texts['kk'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    if (
        empty($name) ||
        empty($email) ||
        empty($password) ||
        empty($confirmPassword)
    ) {
        $message = $tr['empty'];
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = $tr['invalid_email'];
        $messageType = "error";

    } elseif (strlen($password) < 6) {

        $message = $tr['short_password'];
        $messageType = "error";

    } elseif ($password !== $confirmPassword) {

        $message = $tr['password_mismatch'];
        $messageType = "error";

    } else {

        try {

            $checkEmail = $pdo->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $checkEmail->execute([$email]);

            if ($checkEmail->fetch()) {

                $message = $tr['email_exists'];
                $messageType = "error";

            } else {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Жаңа пайдаланушыға автоматты түрде user рөлі беріледі
                $sql = "INSERT INTO users (name, email, password, role)
                        VALUES (?, ?, ?, ?)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $name,
                    $email,
                    $hashedPassword,
                    'user'
                ]);

                $userId = $pdo->lastInsertId();

                session_regenerate_id(true);

                $_SESSION["user_id"] = $userId;
                $_SESSION["user_name"] = $name;
                $_SESSION["user_email"] = $email;
                $_SESSION["role"] = 'user';

                header("Location: dashboard.php");
                exit;
            }

        } catch (PDOException $e) {

            $message = $tr['error'];
            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkillMatchAI — <?= htmlspecialchars($tr['title']) ?></title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="form-page">

    <div class="form-box">

        <div class="form-heading">

            <span class="small-label">SKILLMATCHAI</span>

            <h2><?= htmlspecialchars($tr['title']) ?></h2>

            <p><?= htmlspecialchars($tr['subtitle']) ?></p>

        </div>

        <?php if ($message != ""): ?>

            <div class="message <?= htmlspecialchars($messageType) ?>">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>

        <form action="register.php" method="POST">

            <label><?= htmlspecialchars($tr['name']) ?></label>

            <input
                type="text"
                name="name"
                placeholder="<?= htmlspecialchars($tr['name_placeholder']) ?>"
                value="<?= htmlspecialchars($name) ?>"
                required
            >

            <label><?= htmlspecialchars($tr['email']) ?></label>

            <input
                type="email"
                name="email"
                placeholder="example@gmail.com"
                value="<?= htmlspecialchars($email) ?>"
                required
            >

            <label><?= htmlspecialchars($tr['password']) ?></label>

            <input
                type="password"
                name="password"
                placeholder="<?= htmlspecialchars($tr['password_placeholder']) ?>"
                required
            >

            <label><?= htmlspecialchars($tr['confirm_password']) ?></label>

            <input
                type="password"
                name="confirmPassword"
                placeholder="<?= htmlspecialchars($tr['confirm_placeholder']) ?>"
                required
            >

            <button type="submit" class="btn">
                <?= htmlspecialchars($tr['submit']) ?> →
            </button>

        </form>

        <div class="form-bottom">

            <?= htmlspecialchars($tr['have_account']) ?>

            <a href="login.php">
                <?= htmlspecialchars($tr['login']) ?>
            </a>

        </div>

    </div>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
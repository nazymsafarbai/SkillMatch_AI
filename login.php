<?php
session_start();

require_once 'database.php';
require_once 'lang.php';

$message = "";
$messageType = "";

$email = "";

$texts = [
    'kk' => [
        'welcome' => 'ҚАЙТА ОРАЛҒАНЫҢА ҚУАНЫШТЫМЫЗ',
        'title' => 'Жүйеге кіру',
        'subtitle' => 'Жеке кабинетіңе өту үшін мәліметтеріңді енгіз.',
        'email' => 'Email',
        'password' => 'Құпиясөз',
        'email_placeholder' => 'example@gmail.com',
        'password_placeholder' => 'Құпиясөзіңді енгіз',
        'submit' => 'Кіру',
        'no_account' => 'Аккаунтың жоқ па?',
        'register' => 'Тіркелу',
        'empty' => 'Барлық өрістерді толтырыңыз!',
        'invalid_email' => 'Email мекенжайы дұрыс емес!',
        'wrong' => 'Email немесе құпиясөз қате!',
        'error' => 'Кіру кезінде қате пайда болды!'
    ],

    'ru' => [
        'welcome' => 'РАДЫ СНОВА ВАС ВИДЕТЬ',
        'title' => 'Вход в систему',
        'subtitle' => 'Введите свои данные, чтобы перейти в личный кабинет.',
        'email' => 'Email',
        'password' => 'Пароль',
        'email_placeholder' => 'example@gmail.com',
        'password_placeholder' => 'Введите пароль',
        'submit' => 'Войти',
        'no_account' => 'Нет аккаунта?',
        'register' => 'Регистрация',
        'empty' => 'Заполните все поля!',
        'invalid_email' => 'Неверный адрес электронной почты!',
        'wrong' => 'Неверный email или пароль!',
        'error' => 'Произошла ошибка при входе!'
    ],

    'en' => [
        'welcome' => 'WELCOME BACK',
        'title' => 'Log in',
        'subtitle' => 'Enter your details to access your dashboard.',
        'email' => 'Email',
        'password' => 'Password',
        'email_placeholder' => 'example@gmail.com',
        'password_placeholder' => 'Enter your password',
        'submit' => 'Log in',
        'no_account' => "Don't have an account?",
        'register' => 'Register',
        'empty' => 'Please fill in all fields!',
        'invalid_email' => 'Invalid email address!',
        'wrong' => 'Incorrect email or password!',
        'error' => 'An error occurred while logging in!'
    ]
];

$tr = $texts[$lang] ?? $texts['kk'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $message = $tr['empty'];
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = $tr['invalid_email'];
        $messageType = "error";

    } else {

        try {

            $sql = "SELECT * FROM users WHERE email = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user["password"])) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];

                // Пайдаланушының рөлін сессияға сақтау
                $_SESSION["role"] = $user["role"];

                header("Location: dashboard.php");
                exit;

            } else {

                $message = $tr['wrong'];
                $messageType = "error";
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

            <span class="small-label">
                <?= htmlspecialchars($tr['welcome']) ?>
            </span>

            <h2><?= htmlspecialchars($tr['title']) ?></h2>

            <p><?= htmlspecialchars($tr['subtitle']) ?></p>

        </div>

        <?php if ($message != ""): ?>

            <div class="message <?= htmlspecialchars($messageType) ?>">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>

        <form action="login.php" method="POST">

            <label><?= htmlspecialchars($tr['email']) ?></label>

            <input
                type="email"
                name="email"
                placeholder="<?= htmlspecialchars($tr['email_placeholder']) ?>"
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

            <button type="submit" class="btn">
                <?= htmlspecialchars($tr['submit']) ?> →
            </button>

        </form>

        <div class="form-bottom">

            <?= htmlspecialchars($tr['no_account']) ?>

            <a href="register.php">
                <?= htmlspecialchars($tr['register']) ?>
            </a>

        </div>

    </div>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
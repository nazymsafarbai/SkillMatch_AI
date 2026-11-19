
<?php
session_start();

require_once 'database.php';

$message = "";
$messageType = "";

$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $message = "Барлық өрістерді толтырыңыз!";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Email мекенжайын дұрыс енгізіңіз!";
        $messageType = "error";

    } elseif (strlen($password) < 6) {
        $message = "Құпиясөз кемінде 6 таңбадан тұруы керек!";
        $messageType = "error";

    } elseif ($password !== $confirmPassword) {
        $message = "Құпиясөздер сәйкес келмейді!";
        $messageType = "error";

    } else {
        try {
            $checkEmail = $pdo->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $checkEmail->execute([$email]);

            if ($checkEmail->fetch()) {
                $message = "Бұл email бұрын тіркелген!";
                $messageType = "error";

            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $sql = "INSERT INTO users (name, email, password)
                        VALUES (?, ?, ?)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $name,
                    $email,
                    $hashedPassword
                ]);

                $userId = $pdo->lastInsertId();

                session_regenerate_id(true);

                $_SESSION["user_id"] = $userId;
                $_SESSION["user_name"] = $name;
                $_SESSION["user_email"] = $email;

                header("Location: dashboard.php");
                exit;
            }

        } catch (PDOException $e) {
            $message = "Тіркелу кезінде қате пайда болды!";
            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillMatchAI — Тіркелу</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="form-page">
    <div class="form-box">

        <div class="form-heading">
            <span class="small-label">SKILLMATCHAI</span>
            <h2>Тіркелу</h2>
            <p>Өз болашағыңа алғашқы қадамыңды жаса!</p>
        </div>

        <?php if ($message != ""): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">

            <label>Аты-жөнің</label>
            <input type="text" name="name"
                   placeholder="Атыңды енгіз"
                   value="<?php echo htmlspecialchars($name); ?>">

            <label>Email</label>
            <input type="email" name="email"
                   placeholder="example@gmail.com"
                   value="<?php echo htmlspecialchars($email); ?>">

            <label>Құпиясөз</label>
            <input type="password" name="password"
                   placeholder="Кемінде 6 таңба">

            <label>Құпиясөзді қайтала</label>
            <input type="password" name="confirmPassword"
                   placeholder="Құпиясөзді қайтала">

            <button type="submit" class="btn">Тіркелу →</button>

        </form>

        <div class="form-bottom">
            Аккаунтың бар ма?
            <a href="login.php">Кіру</a>
        </div>

    </div>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>


<?php
session_start();

require_once 'database.php';

$message = "";
$messageType = "";

$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {
        $message = "Барлық өрістерді толтырыңыз!";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Email мекенжайы дұрыс емес!";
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

                header("Location: dashboard.php");
                exit;

            } else {
                $message = "Email немесе құпиясөз қате!";
                $messageType = "error";
            }

        } catch (PDOException $e) {
            $message = "Кіру кезінде қате пайда болды!";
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
    <title>SkillMatchAI — Кіру</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="form-page">
    <div class="form-box">

        <div class="form-heading">
            <span class="small-label">ҚАЙТА ОРАЛҒАНЫҢА ҚУАНЫШТЫМЫЗ</span>
            <h2>Жүйеге кіру</h2>
            <p>Жеке кабинетіңе өту үшін мәліметтеріңді енгіз.</p>
        </div>

        <?php if ($message != ""): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">

            <label>Email</label>
            <input type="email" name="email"
                   placeholder="example@gmail.com"
                   value="<?php echo htmlspecialchars($email); ?>">

            <label>Құпиясөз</label>
            <input type="password" name="password"
                   placeholder="Құпиясөзіңді енгіз">

            <button type="submit" class="btn">Кіру →</button>

        </form>

        <div class="form-bottom">
            Аккаунтың жоқ па?
            <a href="register.php">Тіркелу</a>
        </div>

    </div>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>

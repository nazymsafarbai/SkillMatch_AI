
<?php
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
        $message = "Мәліметтер қабылданды. Нақты аккаунтты тексеру 11-аптада қосылады.";
        $messageType = "success";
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

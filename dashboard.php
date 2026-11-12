
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$careers = [
    "Web Developer",
    "Data Analyst",
    "UI/UX Designer",
    "Python Developer",
    "Database Administrator"
];

$search = trim($_GET["search"] ?? "");
$results = [];

foreach ($careers as $career) {
    if ($search == "" || stripos($career, $search) !== false) {
        $results[] = $career;
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillMatchAI — Жеке кабинет</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="container">

    <section class="dashboard-welcome">
        <span class="small-label">ЖЕКЕ КАБИНЕТ</span>

        <h1>
            Қош келдіңіз,
            <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
        </h1>

        <p>
            Өзіңе сәйкес келетін мамандықтарды осы жерден іздей аласың.
        </p>

        <p>
            Email:
            <?php echo htmlspecialchars($_SESSION["user_email"]); ?>
        </p>

    </section>

    <section>
        <div class="section-heading">
            <span>СЕНІҢ МҮМКІНДІКТЕРІҢ</span>
            <h2>Қандай дағдыларың бар?</h2>
        </div>

        <div class="skill-list">
            <span class="skill">HTML</span>
            <span class="skill">CSS</span>
            <span class="skill">JavaScript</span>
            <span class="skill">Python</span>
            <span class="skill">SQL</span>
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <span>МАНСАПТЫҚ БАҒЫТ</span>
            <h2>Мамандықтарды іздеу</h2>
        </div>

        <form action="dashboard.php" method="GET" class="search-form">
            <input type="text" name="search"
                   placeholder="Мамандық атауын енгіз..."
                   value="<?php echo htmlspecialchars($search); ?>">

            <button type="submit" class="btn">Іздеу</button>
        </form>

        <?php if (count($results) > 0): ?>

            <?php foreach ($results as $career): ?>

                <div class="career-card">
                    <h3><?php echo htmlspecialchars($career); ?></h3>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Мұндай мамандық табылмады.</p>

        <?php endif; ?>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>

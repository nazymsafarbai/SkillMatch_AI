
<?php
require_once 'lang.php';

// Әкімші екенін тексеру
$isAdmin = isset($_SESSION['user_id']) &&
           (($_SESSION['role'] ?? 'user') === 'admin');
?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillMatchAI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="container">

    <section class="hero">
        <div class="hero-content">

            <span class="hero-label">
                <?php echo $t['welcome']; ?>
            </span>

            <h1>
                <?php echo $t['choose']; ?>
            </h1>

            <p>
                <?php echo $t['description']; ?>
            </p>

            <div class="hero-buttons">

                <!-- Барлық пайдаланушыға көрінеді -->
                <a href="careers.php" class="btn">
                    <?php echo $t['careers']; ?> →
                </a>

                <!-- Тек әкімшіге көрінеді -->
                <?php if ($isAdmin): ?>

                    <a href="careers.php" class="btn">
                        + <?php echo $t['add_career']; ?>
                    </a>

                <?php endif; ?>

            </div>
        </div>

        <div class="hero-decoration">
            <div class="decoration-card">

                <span class="decoration-icon">✦</span>

                <h3>SkillMatchAI</h3>

                <p>Сенің болашағың — сенің таңдауың</p>

            </div>
        </div>
    </section>

    <section class="section">

        <div class="section-heading">

            <span>
                <?php echo $t['opportunities']; ?>
            </span>

            <h2>
                <?php echo $t['how_it_works']; ?>
            </h2>

        </div>

        <div class="cards">

            <div class="card">

                <div class="card-icon">01</div>

                <h3>
                    <?php echo $t['step1']; ?>
                </h3>

                <p>
                    <?php echo $t['step1_text']; ?>
                </p>

            </div>

            <div class="card">

                <div class="card-icon">02</div>

                <h3>
                    <?php echo $t['step2']; ?>
                </h3>

                <p>
                    <?php echo $t['step2_text']; ?>
                </p>

            </div>

            <div class="card">

                <div class="card-icon">03</div>

                <h3>
                    <?php echo $t['step3']; ?>
                </h3>

                <p>
                    <?php echo $t['step3_text']; ?>
                </p>

            </div>

        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>

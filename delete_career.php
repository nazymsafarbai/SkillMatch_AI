
<?php
session_start();

require_once 'database.php';

// Жүйеге кіргенін тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Тек әкімшіге рұқсат беру
if (($_SESSION['role'] ?? 'user') !== 'admin') {
    header("Location: careers.php");
    exit;
}

// Тек POST сұранысын қабылдау
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: careers.php");
    exit;
}

// Мамандық ID нөмірін тексеру
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: careers.php");
    exit;
}

// Мамандықты өшіру
$sql = "DELETE FROM careers WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: careers.php");
exit;
?>

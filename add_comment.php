
<?php
session_start();

require_once 'database.php';

// Пайдаланушы жүйеге кірген болуы керек
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Тек POST сұранысын қабылдау
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: careers.php");
    exit;
}

// Пайдаланушы ID нөмірін тексеру
$user_id = filter_var($_SESSION['user_id'], FILTER_VALIDATE_INT);

if (!$user_id || $user_id < 1) {
    header("Location: login.php");
    exit;
}

// Формадан келген мәліметтер
$career_id = filter_input(INPUT_POST, 'career_id', FILTER_VALIDATE_INT);
$comment = trim($_POST['comment'] ?? '');

// Мәліметтерді тексеру
if (!$career_id || $career_id < 1 || $comment === '' || mb_strlen($comment, 'UTF-8') > 2000) {
    header("Location: careers.php");
    exit;
}

// Мұндай мамандық бар екенін тексеру
$check = $pdo->prepare("SELECT id FROM careers WHERE id = ?");
$check->execute([$career_id]);

if (!$check->fetch()) {
    header("Location: careers.php");
    exit;
}

// Пікірді дерекқорға сақтау
$sql = "INSERT INTO career_comments (career_id, user_id, comment)
        VALUES (?, ?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$career_id, $user_id, $comment]);

// Мамандықтар бетіне қайту
header("Location: careers.php");
exit;

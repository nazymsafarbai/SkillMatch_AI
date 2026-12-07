
<?php

$host = 'sql108.infinityfree.com';
$dbname = 'if0_43634236_SkillMatchAI';
$username = 'if0_43634236';
$password = 'Baanme06';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Дерекқорға қосылу қатесі!");
}

?>

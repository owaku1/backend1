<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $jmeno = trim($_POST["jmeno"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $zprava = trim($_POST["zprava"] ?? "");

    if ($jmeno !== "" && $email !== "" && $zprava !== "") {
        $stmt = $pdo->prepare("INSERT INTO kontakty (jmeno, email, zprava) VALUES (?, ?, ?)");
        $stmt->execute([$jmeno, $email, $zprava]);
    }
}

header("Location: index.php");
exit;
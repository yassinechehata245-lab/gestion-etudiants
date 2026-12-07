
<?php
require_once "config/database.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Identifiant invalide.");
}

$stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
?>

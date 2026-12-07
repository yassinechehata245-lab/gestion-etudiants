
<?php
require_once "config/database.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Identifiant invalide.");
}

$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = ?");
$stmt->execute([$id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    die("Étudiant introuvable.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $numero = trim($_POST["numero"]);
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $email = trim($_POST["email"]);
    $filiere = trim($_POST["filiere"]);
    $niveau = trim($_POST["niveau"]);

    if ($numero && $nom && $prenom && $email && $filiere && $niveau) {

        $sql = "UPDATE etudiants
                SET numero=?, nom=?, prenom=?, email=?, filiere=?, niveau=?
                WHERE id=?";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $numero, $nom, $prenom,
                $email, $filiere, $niveau, $id
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $message = "Erreur : vérifie les informations saisies.";
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier étudiant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-container">
    <h1>Modifier un étudiant</h1>

    <p class="error"><?= htmlspecialchars($message ?? "") ?></p>

    <form method="POST">
        <input type="text" name="numero" value="<?= htmlspecialchars($etudiant['numero']) ?>" required>
        <input type="text" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" required>
        <input type="text" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>" required>
        <input type="email" name="email" value="<?= htmlspecialchars($etudiant['email']) ?>" required>
        <input type="text" name="filiere" value="<?= htmlspecialchars($etudiant['filiere']) ?>" required>

        <select name="niveau" required>
            <?php foreach (["1ère année", "2ème année", "3ème année", "Master"] as $niveau): ?>
                <option value="<?= htmlspecialchars($niveau) ?>"
                    <?= $etudiant['niveau'] === $niveau ? 'selected' : '' ?>>
                    <?= htmlspecialchars($niveau) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Enregistrer les modifications</button>
    </form>

    <a href="index.php">← Retour</a>
</div>

</body>
</html>

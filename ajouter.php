
<?php
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $numero = trim($_POST["numero"]);
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $email = trim($_POST["email"]);
    $filiere = trim($_POST["filiere"]);
    $niveau = trim($_POST["niveau"]);

    if ($numero && $nom && $prenom && $email && $filiere && $niveau) {
        try {
            $sql = "INSERT INTO etudiants
                    (numero, nom, prenom, email, filiere, niveau)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $numero, $nom, $prenom,
                $email, $filiere, $niveau
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $message = "Erreur : vérifie que le numéro et l'email sont corrects.";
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
    <title>Ajouter un étudiant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-container">
    <h1>Ajouter un étudiant</h1>

    <p class="error"><?= htmlspecialchars($message) ?></p>

    <form method="POST">
        <input type="text" name="numero" placeholder="Numéro étudiant" required>
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="text" name="prenom" placeholder="Prénom" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="filiere" placeholder="Filière" required>

        <select name="niveau" required>
            <option value="">Choisir le niveau</option>
            <option value="1ère année">1ère année</option>
            <option value="2ème année">2ème année</option>
            <option value="3ème année">3ème année</option>
            <option value="Master">Master</option>
        </select>

        <button type="submit">Enregistrer</button>
    </form>

    <a href="index.php">← Retour</a>
</div>

</body>
</html>

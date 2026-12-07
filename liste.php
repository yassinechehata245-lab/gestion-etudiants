
<?php
require_once "config/database.php";

$stmt = $pdo->query("SELECT * FROM etudiants ORDER BY id DESC");
$etudiants = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des étudiants</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="container">

    <h1>Liste des étudiants</h1>
    <p class="subtitle">Consulter et gérer les étudiants inscrits.</p>

    <div class="section-title">
        <h2>Les étudiants</h2>
        <a href="ajouter.php" class="btn">+ Ajouter un étudiant</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Numéro</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Filière</th>
            <th>Niveau</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($etudiants as $e): ?>
        <tr>
            <td><?= $e['id'] ?></td>
            <td><?= htmlspecialchars($e['numero']) ?></td>
            <td><?= htmlspecialchars($e['nom']) ?></td>
            <td><?= htmlspecialchars($e['prenom']) ?></td>
            <td><?= htmlspecialchars($e['email']) ?></td>
            <td><?= htmlspecialchars($e['filiere']) ?></td>
            <td><?= htmlspecialchars($e['niveau']) ?></td>
            <td>
                <a class="edit" href="modifier.php?id=<?= $e['id'] ?>">Modifier</a>

                <a class="delete"
                   href="supprimer.php?id=<?= $e['id'] ?>"
                   onclick="return confirm('Confirmer la suppression ?')">
                   Supprimer
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

        <?php if (count($etudiants) === 0): ?>
        <tr>
            <td colspan="8">Aucun étudiant enregistré.</td>
        </tr>
        <?php endif; ?>

    </table>

</div>

</body>
</html>

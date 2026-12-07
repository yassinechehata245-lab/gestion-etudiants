
<?php
require_once "config/database.php";

// Total des étudiants
$total = $pdo->query(
    "SELECT COUNT(*) FROM etudiants"
)->fetchColumn();

// Nombre d'étudiants par filière
$filieres = $pdo->query(
    "SELECT filiere, COUNT(*) AS nombre
     FROM etudiants
     GROUP BY filiere"
)->fetchAll();

// Nombre d'étudiants par niveau
$niveaux = $pdo->query(
    "SELECT niveau, COUNT(*) AS nombre
     FROM etudiants
     GROUP BY niveau"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="container">

    <h1>Statistiques</h1>
    <p class="subtitle">Vue générale des étudiants.</p>

    <div class="statistiques">

        <div class="stat-card">
            <h3>Total des étudiants</h3>
            <p><?= $total ?></p>
        </div>

        <div class="stat-card">
            <h3>Nombre de filières</h3>
            <p><?= count($filieres) ?></p>
        </div>

        <div class="stat-card">
            <h3>Nombre de niveaux</h3>
            <p><?= count($niveaux) ?></p>
        </div>

    </div>

    <h2>Répartition par filière</h2>

    <table>
        <tr>
            <th>Filière</th>
            <th>Nombre d'étudiants</th>
        </tr>

        <?php foreach ($filieres as $f): ?>
        <tr>
            <td><?= htmlspecialchars($f['filiere']) ?></td>
            <td><?= $f['nombre'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Répartition par niveau</h2>

    <table>
        <tr>
            <th>Niveau</th>
            <th>Nombre d'étudiants</th>
        </tr>

        <?php foreach ($niveaux as $n): ?>
        <tr>
            <td><?= htmlspecialchars($n['niveau']) ?></td>
            <td><?= $n['nombre'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>

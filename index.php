
<?php
require_once "config/database.php";

// Récupérer les étudiants
$sql = "SELECT * FROM etudiants ORDER BY id DESC";
$stmt = $pdo->query($sql);
$etudiants = $stmt->fetchAll();

// Statistiques
$total = $pdo->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();

$filieres = $pdo->query(
    "SELECT filiere, COUNT(*) AS nombre
     FROM etudiants
     GROUP BY filiere"
)->fetchAll();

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
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <h1>🎓 Gestion des étudiants</h1>
    <p class="subtitle">Tableau de bord de gestion</p>

    <div class="statistiques">
        <div class="stat-card">
            <h3>Total des étudiants</h3>
            <p><?php echo $total; ?></p>
        </div>

        <div class="stat-card">
            <h3>Nombre de filières</h3>
            <p><?php echo count($filieres); ?></p>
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

    <div class="section-title">
        <h2>Liste des étudiants</h2>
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
                <a href="modifier.php?id=<?= $e['id'] ?>" class="edit">Modifier</a>
                <a href="supprimer.php?id=<?= $e['id'] ?>"
                   class="delete"
                   onclick="return confirm('Voulez-vous supprimer cet étudiant ?')">
                   Supprimer
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>

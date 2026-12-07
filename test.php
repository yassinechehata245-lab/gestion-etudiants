<?php
require_once __DIR__ . '/config/database.php';
echo "Connexion OK. Nombre d'étudiants : " . $pdo->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();
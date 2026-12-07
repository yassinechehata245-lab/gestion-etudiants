<?php

if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') {
    // Configuration LOCALE (XAMPP)
    $host     = "localhost";
    $dbname   = "gestion_etudiants";
    $username = "root";
    $password = "";
} else {
    // Configuration INFINITYFREE
    $host     = "sql111.infinityfree.com";
    $dbname   = "if0_43634819_gestion_etudiants";
    $username = "if0_43634819";
    $password = "TON_MOT_DE_PASSE";
}

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
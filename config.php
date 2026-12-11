<?php
/* Connexion unique à la base PostgreSQL (PDO) + démarrage de session en haut de chaque script PHP
 Les identifiants viennent des variables d'environnement définies dans docker-compose.yml */

date_default_timezone_set('Europe/Paris');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dbHost = getenv('DB_HOST') ?: 'db';
$dbPort = getenv('DB_PORT') ?: '5432';
$dbName = getenv('DB_NAME') ?: 'base_de_donnee';
$dbUser = getenv('DB_USER') ?: 'postgres';
$dbPass = getenv('DB_PASSWORD') ?: '12345678@';

try {
    $pdo = new PDO(
        "pgsql:host=$dbHost;port=$dbPort;dbname=$dbName",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
    // Les dates (TIMESTAMPTZ) sont lues et saisies à l'heure de Paris
    $pdo->exec("SET TIME ZONE 'Europe/Paris'");
} catch (PDOException $e) {
    http_response_code(500);
    die('❌ Connexion à la base de données impossible : ' . htmlspecialchars($e->getMessage()));
}

// Les pages d'administration ne sont accessibles qu'à un utilisateur connecté avec le rôle ADMIN
function exiger_admin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
        header('Location: login.html');
        exit();
    }
}

function handleUpload($fileKey, $uploadDir = "uploads/") {
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $ext = pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $ext;
    $dest = $uploadDir . $filename;
    if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $dest)) {
        return $dest;
    }
    return null;
}
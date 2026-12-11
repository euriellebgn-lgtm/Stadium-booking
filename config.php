<?php
session_start();

$host = "db"; // Nom du service PostgreSQL dans docker-compose.yml
$port = "5432";
$username = "postgres";
$password = "12345678@";
$dbname = "base_de_donnee";

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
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
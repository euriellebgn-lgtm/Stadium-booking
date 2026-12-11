<?php
require_once 'config.php';

// CONNEXION : on cherche l'utilisateur par son email puis on vérifie le mot de passe haché
if (isset($_POST['connexion'])) {
    $email        = trim(strtolower($_POST['email'] ?? ''));
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    $stmt = $pdo->prepare("SELECT id_utilisateur, nom, role, mot_de_passe_hash FROM utilisateur WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $utilisateur = $stmt->fetch();

    if (!$utilisateur || !password_verify($mot_de_passe, $utilisateur['mot_de_passe_hash'])) {
        die("❌ Email ou mot de passe incorrect. <a href='login.html'>Réessayer</a>");
    }

    $_SESSION['id_utilisateur'] = $utilisateur['id_utilisateur'];
    $_SESSION['nom']            = $utilisateur['nom'];
    $_SESSION['role']           = $utilisateur['role'];
    setcookie('connecte', '1', 0, '/');
    setcookie('admin', '1', 0, '/');

    // L'admin arrive sur la gestion des concerts, un client revient sur l'accueil
    if ($utilisateur['role'] === 'ADMIN') {
        header('Location: formulaire_concert.php');
    } else {
        setcookie('admin', '', time() - 3600, '/');
        header('Location: index.html');
    } 
    exit();
}

if (isset($_POST['inscription'])) {
    $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, email, mot_de_passe_hash, role) VALUES (:nom, :prenom, :email, :hash, 'CLIENT')");
    try {
        $stmt->execute([
            ':nom' => trim($_POST['nom']),
            ':prenom' => trim($_POST['prenom']),
            ':email' => trim(strtolower($_POST['email'])),
            ':hash' => password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT),
        ]);
    } catch (PDOException $e) {
        die("❌ Cet email est déjà utilisé. <a href='login.html'>Réessayer</a>");
    }
    header('Location: login.html');
    exit();
}
header('Location: login.html');
exit();
?>

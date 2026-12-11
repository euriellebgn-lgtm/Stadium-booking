<?php
require_once "config.php";

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $hash = $user['mot_de_passe_hash'];
        if (password_verify($password, $hash)) {
            session_regenerate_id(true);
            $_SESSION['email']          = $user['email'];
            $_SESSION['role']           = $user['role'];
            $_SESSION['nom']            = $user['nom'];
            $_SESSION['prenom']         = $user['prenom'];
            $_SESSION['id_utilisateur'] = $user['id_utilisateur'];

            $stmt->closeCursor();

            if ($user['role'] === 'ADMIN') {
                header("Location: admin.php");
            } elseif ($user['role'] === 'MANAGER') {
                header("Location: manager_index.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Mot de passe incorrect.";
        }
    } else {
        $error = "Email introuvable.";
    }
    if (isset($stmt)) $stmt->closeCursor();
}

// Affiche l'erreur et propose un retour si la connexion a échoué
if (!empty($error)) {
    echo "<p>" . htmlspecialchars($error) . "</p>";
    echo '<a href="login.html">Retour à la connexion</a>';
}
?>
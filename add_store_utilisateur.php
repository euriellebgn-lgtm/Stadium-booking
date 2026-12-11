<?php
require_once 'config.php';

// 1. AJOUT D'UN UTILISATEUR
if (isset($_POST['valider'])) {
    $nom          = trim($_POST['nom'] ?? '');
    $prenom       = trim($_POST['prenom'] ?? '');
    $email        = trim(strtolower($_POST['email'] ?? ''));
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $role         = $_POST['role'] ?? 'CLIENT';

    if (empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe)) {
        die("❌ Erreur : Tous les champs sont obligatoires.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("❌ Erreur : Format d'adresse email invalide.");
    }

    // Hachage du mot de passe pour la colonne mot_de_passe_hash
    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe_hash, role) 
                VALUES (:nom, :prenom, :email, :hash, :role)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':email'  => $email,
            ':hash'   => $mot_de_passe_hash,
            ':role'   => $role
        ]);

        header('Location: formulaire_utilisateur.php?msg=created');
        exit();

    } catch (PDOException $e) {
        // 23505 = Violation de contrainte UNIQUE sous PostgreSQL
        if ($e->getCode() === '23505') {
            echo "❌ Erreur : Cet email ($email) est déjà utilisé par un autre compte.";
        } else {
            echo "❌ Erreur SQL : " . htmlspecialchars($e->getMessage());
        }
    }
}

// 2. SUPPRESSION D'UN UTILISATEUR
if (isset($_GET['action']) && $_GET['action'] === 'del') {
    $id_utilisateur = $_GET['id'] ?? null;

    if (!$id_utilisateur || !is_numeric($id_utilisateur)) {
        die("❌ Erreur : Identifiant d'utilisateur invalide.");
    }

    try {
        // Vérifier ON DELETE RESTRICT sur artiste et billet
        $checkArtistes = $pdo->prepare("SELECT COUNT(*) FROM artiste WHERE id_manager = :id");
        $checkArtistes->execute([':id' => $id_utilisateur]);
        if ($checkArtistes->fetchColumn() > 0) {
            die("⚠️ Impossible de supprimer : cet utilisateur gère encore un ou plusieurs artistes.");
        }

        $checkBillets = $pdo->prepare("SELECT COUNT(*) FROM billet WHERE id_acheteur = :id");
        $checkBillets->execute([':id' => $id_utilisateur]);
        if ($checkBillets->fetchColumn() > 0) {
            die("⚠️ Impossible de supprimer : cet utilisateur possède des billets enregistrés.");
        }

        $stmt = $pdo->prepare("DELETE FROM utilisateur WHERE id_utilisateur = :id");
        $stmt->execute([':id' => $id_utilisateur]);

        header('Location: formulaire_utilisateur.php?msg=deleted');
        exit();

    } catch (PDOException $e) {
        echo "❌ Erreur SQL : " . htmlspecialchars($e->getMessage());
    }
}

// 3. MODIFICATION D'UN UTILISATEUR
if (isset($_POST['enregistrer'])) {
    $id_utilisateur = $_POST['id_utilisateur'] ?? null;
    $nom            = trim($_POST['nom'] ?? '');
    $prenom         = trim($_POST['prenom'] ?? '');
    $email          = trim(strtolower($_POST['email'] ?? ''));
    $role           = $_POST['role'] ?? 'CLIENT';
    $nouveau_mdp    = $_POST['mot_de_passe'] ?? '';

    try {
        if (!empty($nouveau_mdp)) {
            $hash = password_hash($nouveau_mdp, PASSWORD_DEFAULT);
            $sql = "UPDATE utilisateur 
                    SET nom = :nom, prenom = :prenom, email = :email, role = :role, mot_de_passe_hash = :hash 
                    WHERE id_utilisateur = :id";
            $params = [
                ':nom' => $nom, ':prenom' => $prenom, ':email' => $email,
                ':role' => $role, ':hash' => $hash, ':id' => $id_utilisateur
            ];
        } else {
            // On ne modifie pas le mot de passe si le champ a été laissé vide
            $sql = "UPDATE utilisateur 
                    SET nom = :nom, prenom = :prenom, email = :email, role = :role 
                    WHERE id_utilisateur = :id";
            $params = [
                ':nom' => $nom, ':prenom' => $prenom, ':email' => $email,
                ':role' => $role, ':id' => $id_utilisateur
            ];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        header('Location: formulaire_utilisateur.php?msg=updated');
        exit();

    } catch (PDOException $e) {
        echo "❌ Erreur lors de la modification : " . htmlspecialchars($e->getMessage());
    }
}
?>
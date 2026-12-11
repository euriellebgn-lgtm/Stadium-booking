<?php
require_once 'config.php';

// 1. AJOUT D'UNE SALLE
if (isset($_POST['valider'])) {
    $nom          = trim($_POST['nom'] ?? '');
    $adresse      = trim($_POST['adresse'] ?? '');
    $ville        = trim($_POST['ville'] ?? '');
    $pays         = trim($_POST['pays'] ?? '');
    $capacite_max = (int) ($_POST['capacite_max'] ?? 0);

    if (empty($nom) || empty($adresse) || empty($ville) || empty($pays)) {
        die("❌ Erreur : Tous les champs textuels sont obligatoires.");
    }

    if ($capacite_max <= 0) {
        die("❌ Erreur : La capacité maximale doit être supérieure à 0.");
    }

    try {
        $sql = "INSERT INTO salle (nom, adresse, ville, pays, capacite_max) 
                VALUES (:nom, :adresse, :ville, :pays, :capacite_max)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom'          => $nom,
            ':adresse'      => $adresse,
            ':ville'        => $ville,
            ':pays'         => $pays,
            ':capacite_max' => $capacite_max
        ]);

        header('Location: formulaire_salle.php?msg=created');
        exit();

    } catch (PDOException $e) {
        echo "❌ Erreur SQL : " . htmlspecialchars($e->getMessage());
    }
}

// 2. SUPPRESSION D'UNE SALLE
if (isset($_GET['action']) && $_GET['action'] === 'del') {
    $id_salle = $_GET['id'] ?? null;

    if (!$id_salle || !is_numeric($id_salle)) {
        die("❌ Erreur : Identifiant de salle invalide.");
    }

    try {
        // Sécurité ON DELETE RESTRICT : vérifier qu'aucun concert n'est rattaché à cette salle
        $checkConcerts = $pdo->prepare("SELECT COUNT(*) FROM concert WHERE id_salle = :id");
        $checkConcerts->execute([':id' => $id_salle]);
        $nb_concerts = $checkConcerts->fetchColumn();

        if ($nb_concerts > 0) {
            die("⚠️ Impossible de supprimer : cette salle est encore associée à $nb_concerts concert(s).");
        }

        $stmt = $pdo->prepare("DELETE FROM salle WHERE id_salle = :id");
        $stmt->execute([':id' => $id_salle]);

        header('Location: formulaire_salle.php?msg=deleted');
        exit();

    } catch (PDOException $e) {
        echo "❌ Erreur SQL : " . htmlspecialchars($e->getMessage());
    }
}

// 3. MODIFICATION D'UNE SALLE
if (isset($_POST['enregistrer'])) {
    $id_salle     = $_POST['id_salle'] ?? null;
    $nom          = trim($_POST['nom'] ?? '');
    $adresse      = trim($_POST['adresse'] ?? '');
    $ville        = trim($_POST['ville'] ?? '');
    $pays         = trim($_POST['pays'] ?? '');
    $capacite_max = (int) ($_POST['capacite_max'] ?? 0);

    if ($capacite_max <= 0) {
        die("❌ Erreur : La capacité maximale doit être supérieure à 0.");
    }

    try {
        $sql = "UPDATE salle 
                SET nom = :nom, adresse = :adresse, ville = :ville, pays = :pays, capacite_max = :capacite_max 
                WHERE id_salle = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom'          => $nom,
            ':adresse'      => $adresse,
            ':ville'        => $ville,
            ':pays'         => $pays,
            ':capacite_max' => $capacite_max,
            ':id'           => $id_salle
        ]);

        header('Location: formulaire_salle.php?msg=updated');
        exit();

    } catch (PDOException $e) {
        echo "❌ Erreur lors de la modification : " . htmlspecialchars($e->getMessage());
    }
}
?>
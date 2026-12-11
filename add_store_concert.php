<?php
require_once 'config.php';
exiger_admin();

// 1. AJOUT D'UN CONCERT
if (isset($_POST['valider'])) {
    $titre       = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $debut       = str_replace('T', ' ', $_POST['date_heure_debut'] ?? '');
    $fin         = str_replace('T', ' ', $_POST['date_heure_fin'] ?? '');
    $statut      = $_POST['statut'] ?? 'BROUILLON';
    $id_salle    = $_POST['id_salle'] ?? null;
    $affiche_url = handleUpload('affiche', 'uploads/concerts/');

    if (empty($titre) || empty($debut) || empty($fin) || empty($id_salle)) {
        die("❌ Erreur : Tous les champs obligatoires doivent être remplis.");
    }

    try {
        // Vérifier que la salle existe bien
        $checkSalle = $pdo->prepare("SELECT id_salle FROM salle WHERE id_salle = :id_salle");
        $checkSalle->execute([':id_salle' => $id_salle]);

        if ($checkSalle->rowCount() === 0) {
            die("⚠️ Erreur : La salle sélectionnée n'existe pas.");
        }

        // Insertion (le trigger verifier_salle_libre et chk_concert_dates s'exécutent automatiquement)
        $sql = "INSERT INTO concert (titre, description, date_heure_debut, date_heure_fin, statut, id_salle, affiche_url) 
                VALUES (:titre, :description, :debut, :fin, :statut, :id_salle, :affiche_url)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'       => $titre,
            ':description' => $description !== '' ? $description : null,
            ':debut'       => $debut,
            ':fin'         => $fin,
            ':statut'      => $statut,
            ':id_salle'    => $id_salle,
            ':affiche_url' => $affiche_url
        ]);

        header('Location: formulaire_concert.php?msg=created');
        exit();

    } catch (PDOException $e) {
        // P0001 = RAISE EXCEPTION (ton trigger verifier_salle_libre)
        if ($e->getCode() === 'P0001') {
            echo "⚠️ Conflit de planning : " . htmlspecialchars($e->getMessage());
        } elseif ($e->getCode() === '23514') {
            echo "❌ Erreur : La date de fin doit être strictement postérieure à la date de début.";
        } else {
            echo "❌ Erreur SQL : " . htmlspecialchars($e->getMessage());
        }
    }
}

// 2. SUPPRESSION D'UN CONCERT
if (isset($_GET['action']) && $_GET['action'] === 'del') {
    $id_concert = $_GET['id'] ?? null;

    if (!$id_concert || !is_numeric($id_concert)) {
        die("❌ Erreur : Identifiant de concert invalide.");
    }

    try {
        // Vérifier s'il existe déjà des billets vendus via categorie_billet
        $checkBillets = $pdo->prepare("
            SELECT COUNT(b.id_billet) 
            FROM billet b
            JOIN categorie_billet cb ON b.id_categorie = cb.id_categorie
            WHERE cb.id_concert = :id_concert
        ");
        $checkBillets->execute([':id_concert' => $id_concert]);

        if ($checkBillets->fetchColumn() > 0) {
            die("⚠️ Impossible de supprimer : des billets ont déjà été vendus pour ce concert. Passez son statut à 'ANNULE'.");
        }

        $stmt = $pdo->prepare("DELETE FROM concert WHERE id_concert = :id");
        $stmt->execute([':id' => $id_concert]);

        header('Location: formulaire_concert.php?msg=deleted');
        exit();

    } catch (PDOException $e) {
        echo "❌ Erreur SQL : " . htmlspecialchars($e->getMessage());
    }
}

// 3. MODIFICATION D'UN CONCERT
if (isset($_POST['enregistrer'])) {
    $id_concert  = $_POST['id_concert'] ?? null;
    $titre       = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $debut       = str_replace('T', ' ', $_POST['date_heure_debut'] ?? '');
    $fin         = str_replace('T', ' ', $_POST['date_heure_fin'] ?? '');
    $statut      = $_POST['statut'] ?? 'BROUILLON';
    $id_salle    = $_POST['id_salle'] ?? null;
    $affiche_url = handleUpload('affiche', 'uploads/concerts/');

    try {
        $sql = "UPDATE concert 
                SET titre = :titre, description = :description, date_heure_debut = :debut, 
                    date_heure_fin = :fin, statut = :statut, id_salle = :id_salle, affiche_url = :affiche_url 
                WHERE id_concert = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'       => $titre,
            ':description' => $description !== '' ? $description : null,
            ':debut'       => $debut,
            ':fin'         => $fin,
            ':statut'      => $statut,
            ':id_salle'    => $id_salle,
            ':affiche_url' => $affiche_url,
            ':id'          => $id_concert
        ]);

        header('Location: formulaire_concert.php?msg=updated');
        exit();

    } catch (PDOException $e) {
        echo "❌ Erreur lors de la modification : " . htmlspecialchars($e->getMessage());
    }
}
?>
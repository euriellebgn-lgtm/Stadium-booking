<?php
/* Enregistre les places du panier dans la table billet. */
require_once 'config.php';
header('Content-Type: application/json; charset=utf-8');

// Il faut être connecté pour réserver
if (!isset($_SESSION['id_utilisateur'])) {
    http_response_code(401);
    echo json_encode(['erreur' => 'Connectez-vous pour réserver.']);
    exit();
}

$donnees    = json_decode(file_get_contents('php://input'), true);
$id_concert = (int) ($donnees['concert'] ?? 0);
$places     = $donnees['places'] ?? [];

if ($id_concert <= 0 || empty($places)) {
    http_response_code(400);
    echo json_encode(['erreur' => 'Réservation vide.']);
    exit();
}

try {
    $pdo->beginTransaction();

    $chercherCategorie = $pdo->prepare("SELECT id_categorie FROM categorie_billet WHERE id_concert = :c AND nom = :nom");
    $creerCategorie    = $pdo->prepare("INSERT INTO categorie_billet (id_concert, nom, prix, quantite_totale, quantite_restante)
                                        VALUES (:c, :nom, :prix, 100, 100) RETURNING id_categorie");
    $creerBillet       = $pdo->prepare("INSERT INTO billet (id_categorie, id_acheteur, place, siege) VALUES (:cat, :user, :place, :siege)");
    $siegePris         = $pdo->prepare("SELECT 1 FROM billet b JOIN categorie_billet cb ON cb.id_categorie = b.id_categorie
                                        WHERE cb.id_concert = :c AND b.siege = :siege");

    foreach ($places as $p) {
        // Le siège a peut-être été réservé par quelqu'un d'autre entre-temps
        $siegePris->execute([':c' => $id_concert, ':siege' => $p['id']]);
        if ($siegePris->fetchColumn()) {
            $pdo->rollBack();
            http_response_code(409);
            echo json_encode(['erreur' => 'Le siège ' . $p['seatLabel'] . ' vient d\'être réservé.']);
            exit();
        }

        // Catégorie du concert (fosse, cat1, vip...) : créée la première fois qu'on la réserve
        $chercherCategorie->execute([':c' => $id_concert, ':nom' => $p['category']]);
        $id_categorie = $chercherCategorie->fetchColumn();
        if (!$id_categorie) {
            $creerCategorie->execute([':c' => $id_concert, ':nom' => $p['category'], ':prix' => $p['price']]);
            $id_categorie = $creerCategorie->fetchColumn();
        }

        $creerBillet->execute([
            ':cat'   => $id_categorie,
            ':user'  => $_SESSION['id_utilisateur'],
            ':place' => $p['sectionName'] . ' · ' . $p['seatLabel'],
            ':siege' => $p['id'],
        ]);
    }

    $pdo->commit();
    echo json_encode(['ok' => true]);
} catch (PDOException $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['erreur' => $e->getMessage()]);
}
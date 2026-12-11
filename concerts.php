<?php
/* Concerts de la base, envoyés au JavaScript sous forme d'une variable "concerts". */
require_once 'config.php';
header('Content-Type: application/javascript; charset=utf-8');

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
         'août', 'septembre', 'octobre', 'novembre', 'décembre'];

// Concerts publiés, avec leur salle et le prix le moins cher (39 € si aucune catégorie de billet)
$sql = "SELECT c.id_concert, c.titre, c.description, c.date_heure_debut, c.affiche_url,
               s.nom AS salle, s.ville,
               COALESCE((SELECT MIN(prix) FROM categorie_billet cb WHERE cb.id_concert = c.id_concert), 39) AS prix
        FROM concert c
        JOIN salle s ON s.id_salle = c.id_salle
        WHERE c.statut = 'PUBLIE'
        ORDER BY c.date_heure_debut";

// Artistes d'un concert, dans l'ordre de passage
$stmtArtistes = $pdo->prepare("SELECT a.nom_scene, a.genre_musical
                               FROM concert_artiste ca JOIN artiste a ON a.id_artiste = ca.id_artiste
                               WHERE ca.id_concert = :id ORDER BY ca.ordre_passage");

$stmtSieges = $pdo->prepare("SELECT b.siege FROM billet b
                             JOIN categorie_billet cb ON cb.id_categorie = b.id_categorie
                             WHERE cb.id_concert = :id AND b.siege IS NOT NULL");

$concerts = [];
foreach ($pdo->query($sql) as $c) {
    $stmtArtistes->execute([':id' => $c['id_concert']]);
    $stmtSieges->execute([':id' => $c['id_concert']]);
    $artistes = $stmtArtistes->fetchAll();
    $t = strtotime($c['date_heure_debut']);

    $concerts[] = [
        'id'          => (int) $c['id_concert'],
        'artist'      => $c['titre'],
        'genre'       => $artistes ? (string) $artistes[0]['genre_musical'] : '',
        'date'        => date('Y-m-d', $t),
        'displayDate' => date('j', $t) . ' ' . $mois[(int) date('n', $t)] . ' ' . date('Y', $t),
        'time'        => date('H\hi', $t),
        'location'    => $c['ville'] . ' — ' . $c['salle'],
        'price'       => (float) $c['prix'],
        'placesLeft'  => 'Places disponibles',
        'image'       => $c['affiche_url'] ?: 'concert_image.png',
        'description' => (string) $c['description'],
        'lineup'      => array_column($artistes, 'nom_scene'),
        'reserved'    => $stmtSieges->fetchAll(PDO::FETCH_COLUMN),
    ];
}

echo 'const concerts = ' . json_encode($concerts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ';';

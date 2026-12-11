<?php
    require_once "config.php";
    exiger_admin();

    $artiste_id = $_POST['id_artiste'] ?? null;
    $concert_id = $_POST['id_concert'] ?? null;
    $ordre_passage = $_POST['ordre_passage'] ?? null;
    $sql = "INSERT INTO concert_artiste (id_artiste, id_concert, ordre_passage) VALUES (:id_artiste, :id_concert, :ordre_passage)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_artiste' => $artiste_id,
        ':id_concert' => $concert_id,
        ':ordre_passage' => $ordre_passage
    ]);
    header("Location: formulaire_artiste.php");
?>
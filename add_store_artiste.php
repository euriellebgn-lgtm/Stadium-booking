<?php
    require_once "config.php";
    exiger_admin();


    if (!isset($_SESSION['id_utilisateur'])) {
        header("Location: login.html");
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nom_scene = $_POST["nom_scene"];
        $genre_musical = $_POST["genre_musical"];
        $biographie = $_POST["biographie"];
        $id_manager = $_SESSION['id_utilisateur']; 

        // Handle file upload
        $photo_url = handleUpload('photo', 'uploads/artistes/');

        // Insert data into database
        $sql = "INSERT INTO artiste (nom_scene, genre_musical, biographie, photo_url,id_manager) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom_scene, $genre_musical, $biographie, $photo_url, $id_manager]);

        header("Location: formulaire_artiste.php");
        exit();
    } 

    if (isset($_GET['action']) && $_GET['action'] === 'del') {
        $id_artiste = $_GET['id'];
        $sql = "DELETE FROM artiste WHERE id_artiste = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_artiste]);
        header("Location: formulaire_artiste.php");
        exit();
    }
    
?>
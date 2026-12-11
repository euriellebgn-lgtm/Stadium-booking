<?php 
    require_once "config.php";
    if (!isset($_SESSION['id_utilisateur'])) {
        header("Location: login.html");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des concerts et artistes</title>
</head>
<body>
    <div>
        <h1>Gestion des concerts et artistes</h1>
        <p>Bienvenue, <?php echo htmlspecialchars($_SESSION['nom']); ?>!</p>
    </div>
    <div>
        <h2>Liste de mes artistes</h2>
        <?php
            $sql = "SELECT * FROM artiste WHERE id_manager = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_SESSION['id_utilisateur']]);
            if ($stmt->rowCount() === 0) {
                echo "<p>Aucun artiste trouvé.</p>";
            } else {
            echo "<table border='1'>";
            echo "<tr><th>Nom de scène</th><th>Genre musical</th><th>Biographie</th><th>Photo</th><th>Action</th></tr>";
            while ($artiste = $stmt->fetch()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($artiste['nom_scene']) . "</td>";
                echo "<td>" . htmlspecialchars($artiste['genre_musical']) . "</td>";
                echo "<td>" . htmlspecialchars($artiste['biographie']) . "</td>";
                echo "<td><img src='" . htmlspecialchars($artiste['photo_url']) . "' alt='Photo de l'artiste' width='100'></td>";
                echo "<td><a href='add_store_artiste.php?id=" . $artiste['id_artiste'] . "&action=edit'>Modifier</a> | <a href='add_store_artiste.php?id=" . $artiste['id_artiste'] . "&action=del'>Supprimer</a></td>";
                echo "</tr>";
            }
            echo "</table>";
            }
        ?>
        <br>
        <button onclick="window.location.href='formulaire_artiste.php';">Ajouter un nouvel artiste</button>
        <br>
    </div>
    <div>
        <h2>Liste de mes concerts</h2>
        <?php
            $sql = "SELECT * FROM concert WHERE id_concert IN (SELECT id_concert FROM concert_artiste WHERE id_artiste IN (SELECT id_artiste FROM artiste WHERE id_manager = ?))";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_SESSION['id_utilisateur']]);
            if ($stmt->rowCount() === 0) {
                echo "<p>Aucun concert trouvé.</p>";
            } else {
            echo "<table border='1'>";
            echo "<tr><th>Titre</th><th>Description</th><th>Période</th><th>Salle</th><th>Statut</th><th>Affiche</th><th>Action</th></tr>";
            while ($concert = $stmt->fetch()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($concert['titre']) . "</td>";
                echo "<td>" . htmlspecialchars($concert['description']) . "</td>";
                echo "<td>" . htmlspecialchars($concert['date_heure_debut']) . " - " . htmlspecialchars($concert['date_heure_fin']) . "</td>";
                echo "<td>" . htmlspecialchars($pdo->query("SELECT nom FROM salle WHERE id_salle = " . $concert['id_salle'])->fetch()['nom']) . "</td>";
                echo "<td>" . htmlspecialchars($concert['statut']) . "</td>";
                echo "<td><img src='" . htmlspecialchars($concert['affiche_url']??'') . "' alt='Affiche du concert' width='100'></td>";
                echo "<td><a href='add_store_concert.php?id=" . $concert['id_concert'] . "&action=edit'>Modifier</a> | <a href='add_store_concert.php?id=" . $concert['id_concert'] . "&action=del'>Supprimer</a></td>";
                echo "</tr>";
            }
            echo "</table>";
            }
        ?>
        <br>
        <button onclick="window.location.href='formulaire_concert.php';">Ajouter un nouveau concert</button>
        <br>
    </div>
    <div>
        <h2>Inscrire un artiste à un concert</h2>
        <form action="inscrire_artiste_concert.php" method="post">
            <label for="id_artiste">Artiste:</label>
            <select name="id_artiste" id="id_artiste" required>
                <?php
                $sql = "SELECT id_artiste, nom_scene FROM artiste WHERE id_manager = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$_SESSION['id_utilisateur']]);
                if ($stmt->rowCount() === 0) {
                    echo "<option value=''>Aucun artiste disponible</option>";
                }else {
                while ($artiste = $stmt->fetch()) {
                    echo "<option value='{$artiste['id_artiste']}'>{$artiste['nom_scene']}</option>";
                }
                }
                ?>
            </select><br><br>

            <label for="id_concert">Concert:</label>
            <select name="id_concert" id="id_concert" required>
                <?php
                $sql = "SELECT id_concert, titre FROM concert";
                $stmt = $pdo->prepare($sql);
                $stmt->execute();
                if ($stmt->rowCount() === 0) {
                    echo "<option value=''>Aucun concert disponible</option>";
                }else {
                while ($concert = $stmt->fetch()) {
                    echo "<option value='{$concert['id_concert']}'>{$concert['titre']}</option>";
                }
                }
                ?>
            </select><br><br>

            <label for="ordre_passage">Order de performance:</label>
            <input type="number" name="ordre_passage" min="1" max="10" required>

            <input type="submit" value="Inscrire">
            <input type="reset" value="Annuler">
        </form>
    </div>
</body>
</html>
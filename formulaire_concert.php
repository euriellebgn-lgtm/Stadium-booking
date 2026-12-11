<?php
    require_once "config.php";
    exiger_admin();

    // Récupération des salles existantes en base pour la liste déroulante
    $stmtSalles = $pdo->query("SELECT id_salle, nom, ville, capacite_max FROM salle ORDER BY nom ASC");
    $salles = $stmtSalles->fetchAll();

    // Liste des concerts déjà en base (pour les modifier ou les supprimer)
    $stmtConcerts = $pdo->query("SELECT c.id_concert, c.titre, c.date_heure_debut, c.statut, s.nom AS salle
                                 FROM concert c JOIN salle s ON s.id_salle = c.id_salle
                                 ORDER BY c.date_heure_debut ASC");
    $concerts = $stmtConcerts->fetchAll();
    $artistes = $pdo->query("SELECT id_artiste, nom_scene FROM artiste ORDER BY nom_scene")->fetchAll();

    // Si un id est passé dans l'URL, on pré-remplit le formulaire pour une modification
    $concert = null;
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM concert WHERE id_concert = :id");
        $stmt->execute([':id' => $_GET['id']]);
        $concert = $stmt->fetch();
    }
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr">
    <head>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="style.css" />
        <link rel="stylesheet" href="admin.css" />
        <title>Formulaire : Concert</title>
    </head>
    <body> 
        <header class="top">
            <p><b>BIENVENUE! <?php echo isset($_SESSION['nom']) ? htmlspecialchars($_SESSION['nom']) : ''; ?></b></p>
        </header>
        <div class="layout">
            <aside class="sidebar-mini"> 
                <a href="index.html">Accueil</a> |
                <a href="formulaire_concert.php">Concerts</a> |
                <a href="formulaire_utilisateur.php">Utilisateurs</a> |
                <a href="formulaire_salle.php">Salles</a> |
                <a href="formulaire_artiste.php">Artistes</a> |
                <a href="logout.php">Déconnexion</a>
            </aside>
            <nav class="sidebar-menu form-container">
                <u><h2><?php echo $concert ? "Modification d'un concert" : "Formulaire d'ajout d'un concert"; ?></h2></u>
                <form action="add_store_concert.php" method="POST" enctype="multipart/form-data" >
                    <?php if ($concert): ?>
                        <input type="hidden" name="id_concert" value="<?php echo $concert['id_concert']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Titre du concert :</label>
                        <input type="text" name="titre" maxlength="200" required value="<?php echo $concert ? htmlspecialchars($concert['titre']) : ''; ?>"><br>
                    </div>

                    <div class="form-group">
                        <label>Description :</label>
                        <textarea name="description" rows="4" cols="40"><?php echo $concert ? htmlspecialchars($concert['description'] ?? '') : ''; ?></textarea><br>
                    </div>

                    <div class="form-group">
                        <label>Date et heure de début :</label>
                        <input type="datetime-local" name="date_heure_debut" required value="<?php echo $concert ? date('Y-m-d\TH:i', strtotime($concert['date_heure_debut'])) : ''; ?>"><br>
                    </div>

                    <div class="form-group">
                        <label>Date et heure de fin :</label>
                        <input type="datetime-local" name="date_heure_fin" required value="<?php echo $concert ? date('Y-m-d\TH:i', strtotime($concert['date_heure_fin'])) : ''; ?>"><br>
                    </div>

                    <div class="form-group">
                        <label>Affiche :</label>
                        <input type="file" name="affiche" accept="image/*"><br>
                    </div>

                    <div class="form-group">
                        <label>Statut :</label>
                        <select name="statut" required>
                            <?php foreach (['BROUILLON' => 'Brouillon', 'PUBLIE' => 'Publié', 'ANNULE' => 'Annulé', 'TERMINE' => 'Terminé'] as $valeur => $libelle): ?>
                                <option value="<?php echo $valeur; ?>" <?php echo ($concert && $concert['statut'] === $valeur) ? 'selected' : ''; ?>><?php echo $libelle; ?></option>
                            <?php endforeach; ?>
                        </select><br>
                    </div>

                    <div class="form-group">
                        <label>Salle :</label>
                        <select name="id_salle" required>
                            <option value="">-- Sélectionner une salle --</option>
                            <?php foreach ($salles as $salle): ?>
                                <option value="<?php echo $salle['id_salle']; ?>" <?php echo ($concert && $concert['id_salle'] == $salle['id_salle']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($salle['nom'] . ' (' . $salle['ville'] . ' - ' . $salle['capacite_max'] . ' places)'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select><br>
                    </div>

                    <div>
                        <?php if ($concert): ?>
                            <button type="submit" class="btn-form" name="enregistrer">Enregistrer</button>
                        <?php else: ?>
                            <button type="submit" class="btn-form" name="valider">Ajouter</button>
                        <?php endif; ?>
                        <button type="reset" class="btn-form btn-secondary" onclick="window.location.href='formulaire_concert.php';">Annuler</button>
                    </div>
                </form>
            </nav>
            <main class="content">
                <h2>Concerts enregistrés</h2>
                <table border="1">
                    <tr><th>Titre</th><th>Date</th><th>Salle</th><th>Statut</th><th>Actions</th></tr>
                    <?php foreach ($concerts as $c): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($c['titre']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($c['date_heure_debut'])); ?></td>
                            <td><?php echo htmlspecialchars($c['salle']); ?></td>
                            <td><?php echo $c['statut']; ?></td>
                            <td>
                                <a href="formulaire_concert.php?id=<?php echo $c['id_concert']; ?>">Modifier</a>
                                <a href="add_store_concert.php?action=del&id=<?php echo $c['id_concert']; ?>" onclick="return confirm('Supprimer ce concert ?');">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </main>
        </div>
    </body>
</html>

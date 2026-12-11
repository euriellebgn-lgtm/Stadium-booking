<?php
    require_once "config.php";

    // Récupération des salles existantes en base pour la liste déroulante
    $stmtSalles = $pdo->query("SELECT id_salle, nom, ville, capacite_max FROM salle ORDER BY nom ASC");
    $salles = $stmtSalles->fetchAll();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr">
    <head>
        <meta charset="utf-8"/>
        <title>Formulaire : Concert</title>
        <link rel="stylesheet" href="css/style1.css"/>
        <link rel="stylesheet" href="fontawesome/css/all.min.css">
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://googleapis.com"/>
    </head>
    <body>
        <header class="top">
            <p><b>BIENVENUE! <?php echo isset($_SESSION['nom']) ? htmlspecialchars($_SESSION['nom']) : ''; ?></b></p>
        </header>
        <div class="layout">
            <aside class="sidebar-mini"> 
            
            </aside>
            <nav class="sidebar-menu form-container">
                <u><h2>Formulaire d'ajout d'un concert</h2></u>
                <form action="add_store_concert.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Titre du concert :</label>
                        <input type="text" name="titre" maxlength="200" required><br>
                    </div>

                    <div class="form-group">
                        <label>Description :</label>
                        <textarea name="description" rows="4" cols="40"></textarea><br>
                    </div>

                    <div class="form-group">
                        <label>Date et heure de début :</label>
                        <input type="datetime-local" name="date_heure_debut" required><br>
                    </div>

                    <div class="form-group">
                        <label>Date et heure de fin :</label>
                        <input type="datetime-local" name="date_heure_fin" required><br>
                    </div>

                    <div class="form-group">
                        <label>Affiche :</label>
                        <input type="file" name="affiche_url" accept="image/*"><br>
                    </div>

                    <div class="form-group">
                        <label>Statut :</label>
                        <select name="statut" required>
                            <option value="BROUILLON" selected>Brouillon</option>
                            <option value="PUBLIE">Publié</option>
                            <option value="ANNULE">Annulé</option>
                            <option value="TERMINE">Terminé</option>
                        </select><br>
                    </div>

                    <div class="form-group">
                        <label>Salle :</label>
                        <select name="id_salle" required>
                            <option value="">-- Sélectionner une salle --</option>
                            <?php foreach ($salles as $salle): ?>
                                <option value="<?php echo $salle['id_salle']; ?>">
                                    <?php echo htmlspecialchars($salle['nom'] . ' (' . $salle['ville'] . ' - ' . $salle['capacite_max'] . ' places)'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select><br>
                    </div>

                    <div>
                        <button type="submit" class="btn-form" name="valider">Créer le concert</button>
                        <button type="reset" class="btn-form btn-secondary" onclick="window.location.href='index.php';">Annuler</button>
                    </div>
                </form>
            </nav>
            <main class="content"></main>
        </div>
    </body>
</html>
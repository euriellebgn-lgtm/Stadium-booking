<?php
    require_once "config.php";
    exiger_admin();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr">
    <head>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="style.css" />
        <link rel="stylesheet" href="admin.css" />
        <title>Formulaire : Salle</title>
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
                <a href="logout.php">Déconnexion</a>
            </aside>
            <nav class="sidebar-menu form-container">
                <u><h2>Formulaire d'ajout d'une salle</h2></u>
                <form action="add_store_salle.php" method="POST">
                    <div class="form-group">
                        <label>Nom de la salle :</label>
                        <input type="text" name="nom" maxlength="150" required><br>
                    </div>

                    <div class="form-group">
                        <label>Adresse :</label>
                        <input type="text" name="adresse" maxlength="255" required><br>
                    </div>

                    <div class="form-group">
                        <label>Ville :</label>
                        <input type="text" name="ville" maxlength="100" required><br>
                    </div>

                    <div class="form-group">
                        <label>Pays :</label>
                        <input type="text" name="pays" maxlength="100" required><br>
                    </div>

                    <div class="form-group">
                        <label>Capacité maximale :</label>
                        <input type="number" name="capacite_max" min="1" required><br>
                    </div>

                    <div>
                        <button type="submit" class="btn-form" name="valider">Ajouter</button>
                        <button type="reset" class="btn-form btn-secondary" onclick="window.location.href='formulaire_salle.php';">Annuler</button>
                    </div>
                </form>
            </nav>
            <main class="content"></main>
        </div>
    </body>
</html>
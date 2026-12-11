<?php
    require_once "config.php";
    exiger_admin();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr">
    <head>
        <meta charset="utf-8"/>
        <title>Formulaire : Artiste</title>
        <link rel="stylesheet" href="admin.css" />
        <link rel="stylesheet" href="style.css" />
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
                <a href="index.html">Accueil</a> |
                <a href="formulaire_concert.php">Concerts</a> |
                <a href="formulaire_utilisateur.php">Utilisateurs</a> |
                <a href="formulaire_salle.php">Salles</a> |
                <a href="formulaire_artiste.php">Artistes</a> |
                <a href="logout.php">Déconnexion</a>
            </aside>
            
            </aside>
            <nav class="sidebar-menu form-container">
                <u><h2>Formulaire d'ajout d'un artiste</h2></u>
                <form action="add_store_artiste.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nom de scène :</label>
                        <input type="text" name="nom_scene" maxlength="100" required><br>
                    </div>

                    <div class="form-group">
                        <label>Genre Musical :</label>
                        <input type="text" name="genre_musical" maxlength="100" required><br>
                    </div>

                    <div class ="form-group">
                        <label>Biographie :</label>
                        <textarea name = "biographie"></textarea><br>
                    </div>
                    <div class="form-group">
                        <label>Photo :</label>
                        <input type="file" name="photo" accept="image/*"><br>
                    </div>

                    <div>
                        <button type="submit" class="btn-form" name="valider">Ajouter</button>
                        <button type="reset" class="btn-form btn-secondary" onclick="window.location.href='index.php';">Annuler</button>
                    </div>
                </form>
            </nav>
            <main class="content"></main>
        </div>
    </body>
</html>
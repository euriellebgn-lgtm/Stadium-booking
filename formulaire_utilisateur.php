<?php
    require_once "config.php";
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr">
    <head>
        <meta charset="utf-8"/>
        <title>Formulaire : Nouvel utilisateur</title>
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
                <u><h2>Formulaire d'ajout d'un utilisateur</h2></u>
                <form action="add_store_utilisateur.php" method="POST">
                    <div class="form-group">
                        <label>Nom :</label>
                        <input type="text" name="nom" maxlength="100" required><br>
                    </div>

                    <div class="form-group">
                        <label>Prénom :</label>
                        <input type="text" name="prenom" maxlength="100" required><br>
                    </div>

                    <div class="form-group">
                        <label>Email :</label>
                        <input type="email" name="email" maxlength="255" required><br>
                    </div>

                    <div class="form-group">
                        <label>Mot de passe :</label>
                        <input type="password" name="mot_de_passe" required><br>
                    </div>

                    <div class="form-group">
                        <label>Rôle :</label>
                        <select name="role" required>
                            <option value="CLIENT" selected>Client</option>
                            <option value="MANAGER">Manager</option>
                            <option value="ADMIN">Administrateur</option>
                        </select><br>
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
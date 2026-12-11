<?php
    require_once "config.php";
    exiger_admin();

    // Liste des utilisateurs déjà en base (pour les modifier ou les supprimer)
    $stmtUtilisateurs = $pdo->query("SELECT id_utilisateur, nom, prenom, email, role FROM utilisateur ORDER BY nom ASC");
    $utilisateurs = $stmtUtilisateurs->fetchAll();

    // Si un id est passé dans l'URL, on pré-remplit le formulaire pour une modification
    $utilisateur = null;
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT id_utilisateur, nom, prenom, email, role FROM utilisateur WHERE id_utilisateur = :id");
        $stmt->execute([':id' => $_GET['id']]);
        $utilisateur = $stmt->fetch();
    }
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr">
    <head>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="style.css" />
        <link rel="stylesheet" href="admin.css" />
        <title>Formulaire : Nouvel utilisateur</title>
    </head>
    <body>
        <header class="top">
            <p><b>BIENVENUE! <?php echo isset($_SESSION['nom']) ? htmlspecialchars($_SESSION['nom']) : ''; ?></b></p>
        </header>
        <div class="layout">
            <aside class="sidebar-mini"> 
                <aside class="sidebar-mini"> 
                <a href="index.html">Accueil</a> |
                <a href="formulaire_concert.php">Concerts</a> |
                <a href="formulaire_utilisateur.php">Utilisateurs</a> |
                <a href="formulaire_salle.php">Salles</a> |
                <a href="logout.php">Déconnexion</a>
            </aside>
            <nav class="sidebar-menu form-container">
                <u><h2><?php echo $utilisateur ? "Modification d'un utilisateur" : "Formulaire d'ajout d'un utilisateur"; ?></h2></u>
                <form action="add_store_utilisateur.php" method="POST">
                    <?php if ($utilisateur): ?>
                        <input type="hidden" name="id_utilisateur" value="<?php echo $utilisateur['id_utilisateur']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Nom :</label>
                        <input type="text" name="nom" maxlength="100" required value="<?php echo $utilisateur ? htmlspecialchars($utilisateur['nom']) : ''; ?>"><br>
                    </div>

                    <div class="form-group">
                        <label>Prénom :</label>
                        <input type="text" name="prenom" maxlength="100" required value="<?php echo $utilisateur ? htmlspecialchars($utilisateur['prenom']) : ''; ?>"><br>
                    </div>

                    <div class="form-group">
                        <label>Email :</label>
                        <input type="email" name="email" maxlength="255" required value="<?php echo $utilisateur ? htmlspecialchars($utilisateur['email']) : ''; ?>"><br>
                    </div>

                    <div class="form-group">
                        <label>Mot de passe<?php echo $utilisateur ? ' (laisser vide pour ne pas le changer)' : ''; ?> :</label>
                        <input type="password" name="mot_de_passe" <?php echo $utilisateur ? '' : 'required'; ?>><br>
                    </div>

                    <div class="form-group">
                        <label>Rôle :</label>
                        <select name="role" required>
                            <option value="CLIENT">Client</option>
                            <option value="ADMIN" <?php echo ($utilisateur && $utilisateur['role'] === 'ADMIN') ? 'selected' : ''; ?>>Administrateur</option>
                        </select><br>
                    </div>

                    <div>
                        <?php if ($utilisateur): ?>
                            <button type="submit" class="btn-form" name="enregistrer">Enregistrer</button>
                        <?php else: ?>
                            <button type="submit" class="btn-form" name="valider">Ajouter</button>
                        <?php endif; ?>
                        <button type="reset" class="btn-form btn-secondary" onclick="window.location.href='formulaire_utilisateur.php';">Annuler</button>
                    </div>
                </form>
            </nav>
            <main class="content">
                <h2>Utilisateurs enregistrés</h2>
                <table border="1">
                    <tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Rôle</th><th>Actions</th></tr>
                    <?php foreach ($utilisateurs as $u): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($u['nom']); ?></td>
                            <td><?php echo htmlspecialchars($u['prenom']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><?php echo $u['role']; ?></td>
                            <td>
                                <a href="formulaire_utilisateur.php?id=<?php echo $u['id_utilisateur']; ?>">Modifier</a>
                                <a href="add_store_utilisateur.php?action=del&id=<?php echo $u['id_utilisateur']; ?>" onclick="return confirm('Supprimer cet utilisateur ?');">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </main>
        </div>
    </body>
</html>

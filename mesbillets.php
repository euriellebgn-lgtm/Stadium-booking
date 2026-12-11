<?php
/* Liste des billets réservés par l'utilisateur connecté */
require_once 'config.php';

if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: login.html');
    exit();
}

$stmt = $pdo->prepare("SELECT b.code_unique, b.place, b.date_achat, b.statut, cb.prix,
                              c.titre, c.date_heure_debut, s.nom AS salle, s.ville
                       FROM billet b
                       JOIN categorie_billet cb ON cb.id_categorie = b.id_categorie
                       JOIN concert c ON c.id_concert = cb.id_concert
                       JOIN salle s ON s.id_salle = c.id_salle
                       WHERE b.id_acheteur = :id
                       ORDER BY c.date_heure_debut, b.place");
$stmt->execute([':id' => $_SESSION['id_utilisateur']]);
$billets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Echo — Mes billets</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="admin.css" />
</head>
<body>
  <header class="navbar solid-nav">
    <a href="index.html" class="logo">✦ Echo</a>
    <nav class="nav-links">
      <a href="index.html">Accueil</a>
      <a href="upcoming.html">Concerts</a>
    </nav>
    <div class="nav-actions">
      <a href="logout.php" class="btn-outline">Déconnexion</a>
    </div>
  </header>

  <main class="container">
    <h1>Mes billets</h1>

    <?php if (empty($billets)): ?>
      <p>Vous n'avez encore réservé aucun billet. <a href="upcoming.html">Voir les concerts</a></p>
    <?php else: ?>
      <table border="1">
        <tr><th>Concert</th><th>Date</th><th>Salle</th><th>Place</th><th>Prix</th><th>Statut</th><th>Code</th></tr>
        <?php foreach ($billets as $b): ?>
          <tr>
            <td><?php echo htmlspecialchars($b['titre']); ?></td>
            <td><?php echo date('d/m/Y H:i', strtotime($b['date_heure_debut'])); ?></td>
            <td><?php echo htmlspecialchars($b['salle'] . ' (' . $b['ville'] . ')'); ?></td>
            <td><?php echo htmlspecialchars($b['place']); ?></td>
            <td><?php echo $b['prix']; ?> €</td>
            <td><?php echo $b['statut']; ?></td>
            <td><?php echo substr($b['code_unique'], 0, 8); ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </main>
</body>
</html>
<?php
  require_once "config.php";

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Echo — Billetterie Concert</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <div class="wrapper">
    <header class="navbar">
      <a href="index.php" class="logo">✦ Echo</a>
      <nav class="nav-links">
        <a href="index.php">Accueil</a>
        <a href="upcoming.html">Concerts</a>
        <a href="#contact">Contact</a>
        <?php if (isset($_SESSION['id_utilisateur']) && $_SESSION['role'] === 'MANAGER') {
          echo '<a href="manager_index.php">Manager</a>';
        } ?>
      </nav>
      <div class="nav-actions">
        <?php if (isset($_SESSION['id_utilisateur'])){
          echo '<span class="user-info">Bienvenue, ' . htmlspecialchars($_SESSION['prenom']) . '!</span>';
          echo '<a href="logout.php" class="btn-outline">Déconnexion</a>';
        } else {
          echo '<a href="login.html" class="btn-outline">Connexion</a>';
        } ?>
      </div>
    </header>

    <section class="principal">
      <h1>TROUVE TON PROCHAIN CONCERT</h1>
      <form class="search-bar" id="search-form">
        <input type="text" id="filter-artist" placeholder="Artiste ou groupe" />
        <input type="date" id="filter-date" />
        <input type="text" id="filter-location" placeholder="Ville ou salle" />
        <button type="submit" class="btn-primary">RECHERCHER</button>
      </form>
    </section>
  </div>

  <main class="container">
    <div class="roll-wrapper">
      <!--JavaScript-->
      <div class="roll-track" id="concerts-track"></div>
    </div>
  </main>

  <footer class="footer" id="contact">
    <p>Echo — Billetterie Concert · Contact : contact@echo-demo.fr</p>
  </footer>

  <script src="script.js"></script>
</body>
</html>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nbArticles = 0;
$isConnected = isset($_SESSION['utilisateur']);
$idUtilisateur = $isConnected ? $_SESSION['utilisateur']['id'] ?? null : null;
if ($isConnected && $idUtilisateur && isset($_SESSION['panier'][$idUtilisateur]) && is_array($_SESSION['panier'][$idUtilisateur])) {
    $nbArticles = count($_SESSION['panier'][$idUtilisateur]);
}
?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Ecommerce</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
  
        <li class="nav-item">
          <a class="nav-link" href="index.php">Catégories</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>
      </ul>
    </div>
    <a class="btn btn-outline-primary mx-2" href="panier.php">
        Panier (<?php echo $nbArticles; ?>)
    </a>
    <?php if ($isConnected): ?>
        <a class="btn btn-outline-danger" href="../deconnexion.php">Déconnexion</a>
    <?php else: ?>
        <a class="btn btn-outline-success" href="../connexion.php">Connexion</a>
    <?php endif; ?>
  </div>
</nav>

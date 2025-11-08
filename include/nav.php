<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$connecte = isset($_SESSION['utilisateur']);
$role = $connecte ? ($_SESSION['utilisateur']['role'] ?? null) : null;
if ($connecte && $role === 'admin') {
    $homeLink = 'index.php';
} elseif ($connecte && $role === 'employe') {
    $homeLink = 'employer_commandes.php';
} else {
    $homeLink = 'connexion.php';
}
?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?php echo $homeLink; ?>">Ecommerce</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">

        <?php if ($connecte && $role === 'employe'): ?>
            <li class="nav-item">
              <a class="nav-link" href="employer_commandes.php">Commandes</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="messages_contact.php">Messages contact</a>
            </li>
        <?php endif; ?>

        <?php if (!$connecte): ?>
            <li class="nav-item">
              <a class="nav-link" href="connexion.php">Connexion</a>
            </li>
        <?php endif; ?>

      </ul>
    </div>

    <?php if ($connecte): ?>
      <a class="btn btn-outline-danger ms-auto" href="deconnexion.php">Déconnexion</a>
    <?php endif; ?>
  </div>
</nav>

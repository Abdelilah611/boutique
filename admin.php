<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] !== 'admin') {
    header('Location: connexion.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Admin</title>
</head>
<body>
<?php include 'include/nav.php'; ?>
<div class="container py-3">
    <h3>Bonjour <?= htmlspecialchars($_SESSION['utilisateur']['login']) ?></h3>
    <p>Accédez aux rubriques depuis le menu :</p>
    <ul>
        <li>Liste des catégories</li>
        <li>Liste des produits</li>
        <li>Ajouter un employé</li>
    </ul>
    <a href="deconnexion.php" class="btn btn-outline-danger mt-2">Déconnexion</a>
</div>
</body>
</html>

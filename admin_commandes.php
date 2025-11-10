<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'include/database.php';

if (!isset($_SESSION['utilisateur']) || !in_array($_SESSION['utilisateur']['role'], ['admin', 'employe'])) {
    header('Location: connexion.php');
    exit;
}

$commandes = $pdo->query("
    SELECT c.*, u.login
    FROM commande c
    INNER JOIN utilisateur u ON c.id_utilisateur = u.id
    ORDER BY c.date_commande DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Commandes</title>
</head>
<body>
<?php include 'include/nav.php'; ?>
<div class="container py-2">
    <h4>Liste des commandes</h4>
    <table class="table table-striped">
        <thead>
        <tr>
            <th>#</th>
            <th>Client</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($commandes as $cmd): ?>
            <tr>
                <td><?= $cmd['id'] ?></td>
                <td><?= htmlspecialchars($cmd['login']) ?></td>
                <td><?= $cmd['date_commande'] ?></td>
                <td>
                    <a class="btn btn-info btn-sm" href="detail_commande.php?id=<?= $cmd['id'] ?>">
                        Voir
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>

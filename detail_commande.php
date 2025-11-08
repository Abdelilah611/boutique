<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'include/database.php';

if (!isset($_SESSION['utilisateur']) || !in_array($_SESSION['utilisateur']['role'], ['admin', 'employe'])) {
    header('Location: connexion.php');
    exit;
}

$idCommande = $_GET['id'] ?? null;
if (!$idCommande) {
    header('Location: admin_commandes.php');
    exit;
}

$commandeStmt = $pdo->prepare("
    SELECT c.*, u.login
    FROM commande c
    INNER JOIN utilisateur u ON c.id_utilisateur = u.id
    WHERE c.id = ?
");
$commandeStmt->execute([$idCommande]);
$commande = $commandeStmt->fetch(PDO::FETCH_ASSOC);

if (!$commande) {
    header('Location: admin_commandes.php');
    exit;
}

$lignesStmt = $pdo->prepare("
    SELECT cp.*, p.libelle, p.image
    FROM commande_produit cp
    INNER JOIN produit p ON cp.id_produit = p.id
    WHERE cp.id_commande = ?
");
$lignesStmt->execute([$idCommande]);
$lignes = $lignesStmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($lignes as $l) {
    $total += $l['prix'] * $l['quantite'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Détail commande #<?= $commande['id'] ?></title>
</head>
<body>
<?php include 'include/nav.php'; ?>
<div class="container py-2">
    <h4>Commande #<?= $commande['id'] ?> (client : <?= htmlspecialchars($commande['login']) ?>)</h4>
    <p>Date : <?= $commande['date_commande'] ?> | Statut : <?= $commande['statut'] ?></p>

    <table class="table table-striped">
        <thead>
        <tr>
            <th>Produit</th>
            <th>Image</th>
            <th>Quantité</th>
            <th>Prix (unité)</th>
            <th>Total ligne</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($lignes as $l): ?>
            <tr>
                <td><?= htmlspecialchars($l['libelle']) ?></td>
                <td>
                    <?php if (!empty($l['image'])): ?>
                        <img src="upload/produit/<?= $l['image'] ?>" width="70" alt="">
                    <?php endif; ?>
                </td>
                <td><?= $l['quantite'] ?></td>
                <td><?= $l['prix'] ?> EURO</td>
                <td><?= $l['prix'] * $l['quantite'] ?> EURO</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr>
            <td colspan="4" class="text-end"><strong>Total commande</strong></td>
            <td><strong><?= $total ?> EURO</strong></td>
        </tr>
        </tfoot>
    </table>

    <?php if ($commande['statut'] !== 'validee'): ?>
        <a class="btn btn-success" href="valider_commande.php?id=<?= $commande['id'] ?>">Valider la commande</a>
    <?php endif; ?>
    <a class="btn btn-secondary" href="employer_commandes.php">Retour</a>
</div>
</body>
</html>

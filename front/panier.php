<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['utilisateur']) || !isset($_SESSION['utilisateur']['id'])) {
    header('Location: ../connexion.php');
    exit;
}

require_once '../include/database.php';

$idUtilisateur = $_SESSION['utilisateur']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['vider'])) {
        unset($_SESSION['panier'][$idUtilisateur]);
        header('Location: panier.php');
        exit;
    }

    if (isset($_POST['valider'])) {
        $panier = $_SESSION['panier'][$idUtilisateur] ?? [];

        if (!empty($panier)) {
            $stmt = $pdo->prepare("INSERT INTO commande (id_utilisateur, date_commande) VALUES (?, NOW())");
            $stmt->execute([$idUtilisateur]);
            $idCommande = $pdo->lastInsertId();

            $idProduits = array_keys($panier);
            $idProduitsStr = implode(',', array_map('intval', $idProduits));
            $produits = [];
            if (!empty($idProduitsStr)) {
                $produits = $pdo->query("SELECT * FROM produit WHERE id IN ($idProduitsStr)")->fetchAll(PDO::FETCH_ASSOC);
            }
            $insertLigne = $pdo->prepare("
                INSERT INTO commande_produit (id_commande, id_produit, quantite, prix)
                VALUES (?, ?, ?, ?)
            ");

            foreach ($produits as $p) {
                $idP  = $p['id'];
                $qte  = $panier[$idP];
                $prix = $p['prix'];
                $insertLigne->execute([$idCommande, $idP, $qte, $prix]);
            }

            unset($_SESSION['panier'][$idUtilisateur]);
        }

        header('Location: panier.php');
        exit;
    }
}

$panier = $_SESSION['panier'][$idUtilisateur] ?? [];

$produits = [];
$total = 0;

if (!empty($panier)) {
    $idProduits = array_keys($panier);
    $idProduitsStr = implode(',', array_map('intval', $idProduits));
    $sql = "SELECT * FROM produit WHERE id IN ($idProduitsStr)";
    $produits = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
</head>
<body>
<?php include '../include/nav_front.php'; ?>

<div class="container py-2">
    <h4>Panier (<?php echo isset($_SESSION['panier'][$idUtilisateur]) ? count($_SESSION['panier'][$idUtilisateur]) : 0; ?>)</h4>

    <?php if (empty($panier)) : ?>
        <div class="alert alert-warning">Votre panier est vide.</div>
    <?php else : ?>
        <form method="post">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix</th>
                    <th>Total</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($produits as $produit): ?>
                    <?php
                    $idProduit = $produit['id'];
                    $qte = $panier[$idProduit];
                    $totalProduit = $produit['prix'] * $qte;
                    $total += $totalProduit;
                    ?>
                    <tr>
                        <td><?= $produit['id']; ?></td>
                        <td><img width="80" src="../upload/produit/<?= $produit['image']; ?>" alt=""></td>
                        <td><?= htmlspecialchars($produit['libelle']); ?></td>
                        <td>
                            <?php
                            include '../include/front/counter.php';
                            ?>
                        </td>
                        <td><?= $produit['prix']; ?> EURO</td>
                        <td><?= $totalProduit; ?> EURO</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="5" class="text-end"><strong>Total</strong></td>
                    <td><strong><?= $total; ?> EURO</strong></td>
                </tr>
                <tr>
                    <td colspan="6" class="text-end">
                        <input type="submit" name="valider" class="btn btn-success" value="Valider la commande">
                        <input type="submit" name="vider" class="btn btn-danger"
                               onclick="return confirm('Voulez-vous vraiment vider le panier ?')"
                               value="Vider le panier">
                    </td>
                </tr>
                </tfoot>
            </table>
        </form>
    <?php endif; ?>
</div>

<script src="../assets/js/produit/counter.js"></script>
</body>
</html>

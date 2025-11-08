<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../include/database.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

$sqlState = $pdo->prepare("SELECT * FROM categorie WHERE id=?");
$sqlState->execute([$id]);
$categorie = $sqlState->fetch(PDO::FETCH_ASSOC);

if (!$categorie) {
    header('Location: index.php');
    exit;
}

$sqlState = $pdo->prepare("SELECT * FROM produit WHERE id_categorie=?");
$sqlState->execute([$id]);
$produits = $sqlState->fetchAll(PDO::FETCH_OBJ);
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catégorie | <?php echo htmlspecialchars($categorie['libelle']); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <style>
        body { background: #f5f5f5; }
        .hero {
            background: linear-gradient(135deg, #0d6efd 0%, #5aa6ff 100%);
            color: #fff;
            padding: 2.5rem 1rem;
            border-radius: 1rem;
            margin-top: 1rem;
        }
        .product-card {
            border: none;
            border-radius: 1rem;
            transition: transform .15s, box-shadow .15s;
            background: #fff;
        }
        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        .product-img-wrapper {
            height: 180px;
            background: #f0f2f5;
            border-radius: 1rem 1rem 0 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .product-img-wrapper img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }
    </style>
</head>
<body>
<?php include '../include/nav_front.php'; ?>

<div class="container py-3">

    <div class="hero mb-4">
        <h2 class="mb-1"><?php echo htmlspecialchars($categorie['libelle']); ?></h2>
        <?php if (!empty($categorie['description'])): ?>
            <p class="mb-0"><?php echo nl2br(htmlspecialchars($categorie['description'])); ?></p>
        <?php else: ?>
            <p class="mb-0">Découvrez les produits de cette catégorie.</p>
        <?php endif; ?>
    </div>

    <?php if (empty($produits)): ?>
        <div class="alert alert-info">Aucun produit pour l’instant dans cette catégorie.</div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($produits as $produit): ?>
                <?php $idProduit = $produit->id; ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100">
                        <div class="product-img-wrapper">
                            <?php if (!empty($produit->image)): ?>
                                <img src="../upload/produit/<?= $produit->image ?>"
                                     alt="<?= htmlspecialchars($produit->libelle) ?>">
                            <?php else: ?>
                                <span class="text-muted">Pas d’image</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-1"><?= htmlspecialchars($produit->libelle) ?></h5>
                            <p class="card-text text-muted" style="font-size: 0.8rem; min-height: 45px;">
                                <?= htmlspecialchars($produit->description) ?>
                            </p>
                            <p class="fw-bold mb-1">
                                <?= $produit->prix ?> EURO
                            </p>
                            <p class="text-muted mb-2" style="font-size: 0.7rem;">
                                Ajouté le : <?= date_format(date_create($produit->date_creation), 'd/m/Y') ?>
                            </p>
                            <a href="produit.php?id=<?= $idProduit ?>" class="btn btn-outline-primary btn-sm mb-2">
                                Afficher détails
                            </a>
                            <div>
                                <?php include '../include/front/counter.php'; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<script src="../assets/js/produit/counter.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

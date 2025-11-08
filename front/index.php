<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../include/database.php';
$categories = $pdo->query("SELECT * FROM categorie")->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nos catégories</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
        }
        .hero {
            background: linear-gradient(135deg, #0d6efd 0%, #5aa6ff 100%);
            color: #fff;
            padding: 2.5rem 1rem;
            border-radius: 1rem;
            margin-top: 1rem;
        }
        .category-card {
            transition: transform .2s, box-shadow .2s;
            border: none;
            border-radius: 1rem;
        }
        .category-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>
<?php include '../include/nav_front.php'; ?>

<div class="container py-3">
    <div class="hero mb-4">
        <h2 class="mb-1">Bienvenue sur notre boutique 👋</h2>
        <p class="mb-0">Choisis une catégorie pour voir les produits.</p>
    </div>

    <h4 class="mb-3">Catégories</h4>

    <?php if (empty($categories)): ?>
        <div class="alert alert-info">Aucune catégorie pour le moment.</div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($categories as $categorie): ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card category-card h-100">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2">
                                <?= htmlspecialchars($categorie->libelle) ?>
                            </h5>
                            <p class="card-text flex-grow-1 text-muted" style="font-size: 0.85rem;">
                                <?= nl2br(htmlspecialchars($categorie->description)) ?>
                            </p>
                            <a href="categorie.php?id=<?= $categorie->id ?>" class="btn btn-primary mt-2">
                                Voir les produits
                            </a>
                        </div>
                        <div class="card-footer text-muted" style="font-size: 0.7rem;">
                            Ajoutée le <?= date('d/m/Y', strtotime($categorie->date_creation)) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

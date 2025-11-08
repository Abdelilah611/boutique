<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['utilisateur'])) {
    header('Location: connexion.php');
    exit;
}

$role = $_SESSION['utilisateur']['role'] ?? 'client';
if ($role === 'employe') {
    header('Location: employer_commandes.php');
    exit;
}

if ($role !== 'admin') {
    header('Location: front/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .hero {
            background: linear-gradient(135deg, #0d6efd 0%, #5aa6ff 100%);
            color: #fff;
            padding: 2.3rem 1rem;
            border-radius: 1rem;
            margin-top: 1rem;
            margin-bottom: 1.5rem;
        }
        .shortcut-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03);
            transition: transform .15s, box-shadow .15s;
        }
        .shortcut-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>
<?php include 'include/nav.php'; ?>

<div class="container py-3">

 
    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="card shortcut-card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">📂 Catégories</h5>
                    <p class="card-text text-muted">Ajouter, modifier ou supprimer les catégories.</p>
                    <a href="categories.php" class="btn btn-primary mt-auto">Gérer les catégories</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card shortcut-card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">📦 Produits</h5>
                    <p class="card-text text-muted">Voir la liste et ajouter de nouveaux produits.</p>
                    <a href="produits.php" class="btn btn-primary mt-auto">Gérer les produits</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card shortcut-card h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">👤 Employés</h5>
                    <p class="card-text text-muted">Créer un compte pour un employé qui va gérer les commandes.</p>
                    <a href="ajouter_employe.php" class="btn btn-primary mt-auto">Ajouter un employé</a>
                </div>
            </div>
        </div>
    </div>

    

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

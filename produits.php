<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Liste des produits</title>
</head>
<body>
<?php include 'include/nav.php'?>
<div class="container py-2">
    
<h2>liste des produit</h2>
<a href="ajouter_produit.php" class="btn btn-primary">ajouter produit</a>

    <table class="table table-striped table-hover">
 <thead>
     <tr>
    <th>#ID</th>
    <th>Libelle</th>
    <th>Prix</th>
    <th>Discount</th>
    <th>Categorie</th>
    <th>Image</th>
    <th>Date de creation</th>
    <th>Operations</th>
  </tr>
 </thead>
 <tbody>

    <?php
     require_once'include/database.php';
        $categories = $pdo->query("SELECT produit.*,categorie.libelle as 'categorie_libelle' FROM produit INNER JOIN categorie ON produit.id_categorie = categorie.id")->fetchAll(PDO::FETCH_OBJ);
        foreach ($categories as $produit){
            $prix = $produit->prix;
            $discount = $produit->discount;
            $prixFinale = $prix - (($prix*$discount)/100);
            ?>
            <tr>
                <td><?= $produit->id ?></td>
                <td><?= $produit->libelle ?></td>
                <td><?= $prix ?> EURO</td>
                <td><?= $discount ?> %</td>
                <td><?= $produit->categorie_libelle ?></td>
                <td><?= $produit->date_creation ?></td>
                <td><img class="img-fluid" width="90" src="upload/produit/<?= $produit->image ?>" alt="<?= $produit->libelle ?>"></td>
                
     <td>
       <a class="btn btn-primary" href="modifier_produit.php?id=<?php echo $produit->id ?>">Modifier</a>
        <a class="btn btn-danger" href="supprimer_produit.php?id=<?php echo $produit->id ?>" onclick="return confirm('Voulez vous vraiment supprimer le produit <?php echo $produit->libelle?> ?')">Supprimer</a>
        
     </td>
    
  </tr>
                <?php
             }
            ?>
 </tbody>
</table>
       

</body>
</html>
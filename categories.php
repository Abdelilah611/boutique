<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Liste des categories</title>
</head>
<body>
<?php include 'include/nav.php'?>
<div class="container py-2">
    
<h2>liste des categories</h2>
<a href="ajouter_categorie.php" class="btn btn-primary">ajouter categorie</a>

    <table class="table table-striped table-hover">
 <thead>
     <tr>
    <th>#ID</th>
    <th>Libelle</th>
    <th>Description</th>
    <th>Date</th>
    <th>Operations</th>
  </tr>
 </thead>
 <tbody>

    <?php
     require_once'include/database.php';
              $categories = $pdo->query('SELECT * FROM categorie')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($categories as $categorie){

                ?>
     <tr>
    <td><?php echo $categorie['id'] ?></td>
   <td><?php echo $categorie['libelle'] ?></td>
     <td><?php echo $categorie['description'] ?></td>
     <td><?php echo $categorie['date_creation'] ?></td>
     <td>
        <a href="modifier_categorie.php ?id=<?php echo $categorie['id'] ?>" class="btn btn-primary">Modifier</a>
        <a href="supprimer_categorie.php?id=<?php echo $categorie['id'] ?>"  onclick="return confirm('Voulez vous vraiment supprimer la catégorie <?php echo $categorie['libelle'] ?>');" class="btn btn-danger">Supprimer</a>
     </td>
    
  </tr>
                <?php
             }
            ?>
 </tbody>
</table>
       

</body>
</html>
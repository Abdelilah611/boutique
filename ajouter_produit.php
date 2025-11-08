<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>ajouter produit</title>
</head>
<body>
<?php
require_once 'include/database.php';
include 'include/nav.php'?>
<div class="container py-2">
    <h4>ajouter produit</h4>

    <?php
   if (isset($_POST['ajouter'])) {
        $libelle = $_POST['libelle'];
        $prix = $_POST['prix'];
        $discount = $_POST['discount'];
        $categorie = $_POST['categorie'];
        $description = $_POST['description'];
        $date = date('Y-m-d');
          $filename = 'produit.png';
       
          if (!empty($_FILES['image']['name'])) {
            $image = $_FILES['image']['name'];
            $filename = uniqid() . $image;
            move_uploaded_file($_FILES['image']['tmp_name'], 'upload/produit/' . $filename);
        }
        

          if (!empty($libelle) && !empty($prix) && !empty($categorie)) {
            $sqlState = $pdo->prepare('INSERT INTO produit VALUES (null,?,?,?,?,?,?,?)');
            $inserted = $sqlState->execute([$libelle, $prix, $discount, $categorie, $date, $description, $filename]);
             
         header('location: produits.php');

        }else{
            ?>
            <div class="alert alert-danger" role="alert">
                    libelle , prix , categorie password sont obligatoires
                     </div>
            <?php
         }
    
        echo "Libelle : $libelle , Prix : $prix , Discount : $discount , Categorie : $categorie , Date : $date "; 
         }
                  
            ?>
        

<form method="post" enctype="multipart/form-data">
    <label  class="form-label">Libelle</label>
    <input type="text"  class="form-control" name="libelle">

    <label  class="form-label">Prix</label>
   <input type="number"  class="form-control" step="0,1" name="prix" min="0">

    <label  class="form-label">Discount</label>
   <input type="range" value="0"  class="form-control" name="discount" min="0" max="90">

    <label  class="form-label">Description</label>
   <textarea class="form-control" name="description" > </textarea>


   <label  class="form-label">Image</label>
   <input type="file"  class="form-control" name="image" min="0" max="90">


   <?php
  $categories = $pdo->query('SELECT * FROM categorie')->fetchAll(PDO::FETCH_ASSOC);
   ?>
   <label  class="form-label">categorie</label>
   <select name="categorie" class="from-control">
       <option value="">Choisissez une catégorie</option>
   <?php
            foreach ($categories as $categorie) {
                echo "<option value='" . $categorie['id'] . "'>" . $categorie['libelle'] . "</option>";
            }
            ?>
   </select>



<input type="submit" value="ajouter produit" class="btn btn-primary my-2" name="ajouter">
</form>
</div>

</body>
</html>
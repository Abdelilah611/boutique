<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Modifier produit</title>
</head>
<body>
<?php
require_once 'include/database.php';
include 'include/nav.php'?>
<div class="container py-2">
    <h4>Modifier produit</h4>

    <?php
    $id = $_GET['id'];
    require_once 'include/database.php';
    $sqlState = $pdo->prepare('SELECT * from produit WHERE id=?');
    $sqlState->execute([$id]);
    $produit = $sqlState->fetch(PDO::FETCH_OBJ);
    
    if (isset($_POST['modifier'])) {
        $libelle = $_POST['libelle'];
        $prix = $_POST['prix'];
        $discount = $_POST['discount'];
        $categorie = $_POST['categorie'];
        $description = $_POST['description'];
        
          $filename = $produit->image;
        if (!empty($_FILES['image']['name'])) {
            $image = $_FILES['image']['name'];
            $filename = uniqid() . $image;
            move_uploaded_file($_FILES['image']['tmp_name'], 'upload/produit/' . $filename);
        }


        if (!empty($libelle) && !empty($prix) && !empty($categorie)) {

            if (!empty($filename)) {
                $query = "UPDATE produit 
                                               SET libelle=? ,
                                                    prix=? ,
                                                    discount=? ,
                                                    id_categorie=?,
                                                    description=?,
                                                    image=?
                                                WHERE id = ? ";
                $sqlState = $pdo->prepare($query);
                $updated = $sqlState->execute([$libelle, $prix, $discount, $categorie, $description, $filename, $id]);
            } else {
                $query = "UPDATE produit 
                                                SET libelle=? ,
                                                    prix=? ,
                                                    discount=? ,
                                                    id_categorie=?,
                                                    description=?
                                                WHERE id = ? ";
                $sqlState = $pdo->prepare($query);
                $updated = $sqlState->execute([$libelle, $prix, $discount, $categorie, $description, $id]);
            }
                header('location: produits.php');
            
        } else {
            ?>
            <div class="alert alert-danger" role="alert">
                Libelle , prix , catégorie sont obligatoires.
            </div>
            <?php
        }

    }
    ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $produit->id ?>">
        <label class="form-label">Libelle</label>
        <input type="text" class="form-control" name="libelle" value="<?= $produit->libelle ?>">

        <label class="form-label">Prix</label>
        <input type="number" class="form-control" step="0.1" name="prix" min="0" value="<?= $produit->prix ?>">

        <label class="form-label">Discount</label>
        <input type="range" value="0" class="form-control" name="discount" min="0" max="90" value="<?= $produit->discount ?>">
       
        <label  class="form-label">Description</label>
       <textarea class="form-control" name="description" ><?= $produit->description ?> </textarea>


      <label  class="form-label">Image</label>
       <input type="file"  class="form-control" name="image" >
       <img width="250" class="img img-fluid" src="upload/produit/<?= $produit->image ?>"><br>
       

        <?php

  $categories = $pdo->query('SELECT * FROM categorie')->fetchAll(PDO::FETCH_ASSOC);
   ?>
   <label  class="form-label">categorie</label>
   <select name="categorie" class="from-control">
       <option value="">Choisissez une catégorie</option>
   <?php
            foreach ($categories as $categorie) {
                $selected = $produit->id_categorie == $categorie['id'] ? ' selected ' : '';
                echo "<option $selected value='" . $categorie['id'] . "'>" . $categorie['libelle'] . "</option>";
               
            }
            ?>
   </select>



<input type="submit" value="Modifier produit" class="btn btn-primary my-2" name="modifier">
</form>
</div>

</body>
</html>
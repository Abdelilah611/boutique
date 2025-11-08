<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Modifier categorie<</title>
</head>
<body>
<?php include 'include/nav.php'?>
<div class="container py-2">
    <h4>Modifier categorie</h4>

    <?php
   
    require_once 'include/database.php';
    $sqlState = $pdo->prepare('SELECT * FROM categorie WHERE id=?');
    $id = $_GET['id'];
    $sqlState->execute([$id]);
    $category = $sqlState->fetch(PDO::FETCH_ASSOC); 

     if (isset($_POST['modifier'])) {
            $libelle = $_POST['libelle'];
            $description = $_POST['description'];


              if(!empty($libelle) && !empty($description)){
                 $sqlState = $pdo->prepare('UPDATE categorie
                                                SET libelle = ? ,
                                                    description = ?
                                            WHERE id = ?
                                            ');
                  $sqlState->execute([$libelle,$description,$id]);
         header('location: categories.php');
                 }else{
                    ?>
                  <div class="alert alert-danger" role="alert">
                    libelle , description sont obligatoires
                     </div>
                     <?php

                    }
            
         }
            ?>
        

<form method="post">

    <input type="hidden"  class="form-control" name="id" value="<?php echo $category['id'] ?>">
    <label  class="form-label">Libelle</label>
<input type="text"  class="form-control" name="libelle"value="<?php echo $category['libelle'] ?>">

    <label  class="form-label">Description</label>
    <textarea class="form-control" name="description"><?php echo $category['description'] ?></textarea>

<input type="submit" value="Modifier catégorie" class="btn btn-primary my-2" name="modifier">
</form>
</div>

</body>
</html>
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$qty = 0;


if (isset($_SESSION['utilisateur']) && isset($_SESSION['utilisateur']['id'])) {
    $idUtilisateur = $_SESSION['utilisateur']['id'];

    if (isset($_SESSION['panier'][$idUtilisateur][$idProduit])) {
        $qty = (int) $_SESSION['panier'][$idUtilisateur][$idProduit];
    }
}


$button = $qty == 0 ? 'Ajouter' : 'Modifier';
?>
<div>
    <form method="post" class="counter d-flex" action="ajouter_panier.php">
        <button onclick="return false;" class="btn btn-primary mx-2 counter-moins">-</button>
        <input type="hidden" name="id" value="<?php echo $idProduit; ?>">
        <input class="form-control" type="number" value="<?php echo $qty; ?>" name="qty" id="qty" max="99" min="0">
        <button onclick="return false;" class="btn btn-primary mx-2 counter-plus">+</button>
        <input class="btn btn-success" type="submit" value="<?php echo $button; ?>" name="ajouter">
        
         <?php
        if ($qty != 0) {
            ?>
         <input formaction="supprimer_panier.php"class="btn btn-danger" type="submit" value="Supprimer" name="supprimer">
            <?php
        }
        ?>
    </form>
</div>

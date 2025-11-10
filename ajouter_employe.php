<?php
session_start();
require_once 'include/database.php';

if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] !== 'admin') {
    header('Location: connexion.php');
    exit;
}

if (isset($_POST['ajouter'])) {
    $login = $_POST['login'];
    $pwd   = $_POST['password'];

    if (!empty($login) && !empty($pwd)) {
        $check = $pdo->prepare("SELECT id FROM utilisateur WHERE login = ?");
        $check->execute([$login]);

        if ($check->rowCount() > 0) {
            $message = "Ce login existe déjà.";
        } else {
            $date = date('Y-m-d');

            $pwdHash = password_hash($pwd, PASSWORD_DEFAULT);

            $insert = $pdo->prepare("
                INSERT INTO utilisateur (login, password, date_creation, role)
                VALUES (?, ?, ?, 'employe')
            ");
            $insert->execute([$login, $pwdHash, $date]);

            $message = "Employé ajouté avec succès.";
        }
    } else {
        $message = "login et mot de passe sont obligatoires.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Ajouter un employé</title>
</head>
<body>
<?php include 'include/nav.php'; ?>
<div class="container py-2">
    <h4>Ajouter un employé</h4>
    <?php if (!empty($message)) { ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php } ?>
    <form method="post">
        <label class="form-label">Login</label>
        <input type="text" name="login" class="form-control" required>

        <label class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control" required>

        <input type="submit" name="ajouter" value="Ajouter l'employé" class="btn btn-primary my-2">
    </form>
</div>
</body>
</html>

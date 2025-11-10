<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'include/database.php';

if (isset($_POST['inscription'])) {
    $login = $_POST['login'];
    $pwd   = $_POST['password'];

    if (!empty($login) && !empty($pwd)) {
        $sql = $pdo->prepare("SELECT * FROM utilisateur WHERE login = ?");
        $sql->execute([$login]);

        if ($sql->rowCount() > 0) {
            $message = "Ce login existe déjà, choisissez un autre.";
        } else {
            $date = date('Y-m-d');

            $pwdHash = password_hash($pwd, PASSWORD_DEFAULT);

            $insert = $pdo->prepare("
                INSERT INTO utilisateur (login, password, date_creation, role)
                VALUES (?, ?, ?, ?)
            ");
            $insert->execute([$login, $pwdHash, $date, 'client']);

            header("Location: connexion.php");
            exit;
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
    <title>Inscription</title>
</head>
<body>
<?php include 'include/nav.php'; ?>
<div class="container py-2">
    <h4>Créer un compte</h4>

    <?php if (!empty($message)) { ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php } ?>

    <form method="post">
        <label class="form-label">Login</label>
        <input type="text" name="login" class="form-control">

        <label class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control">

        <input type="submit" name="inscription" value="Créer mon compte" class="btn btn-primary my-2">
    </form>
</div>
</body>
</html>

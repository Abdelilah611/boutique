<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'include/database.php';

$message = null;

if (isset($_SESSION['utilisateur'])) {
    $role = $_SESSION['utilisateur']['role'] ?? 'client';

    if ($role === 'admin') {
        header('Location: index.php'); // ton dashboard admin
        exit;
    } elseif ($role === 'employe') {
        header('Location: employer_commandes.php');
        exit;
    } else {
        header('Location: front/index.php');
        exit;
    }
}

if (isset($_POST['connexion'])) {
    $login = $_POST['login'];
    $pwd   = $_POST['password'];

    if (!empty($login) && !empty($pwd)) {
        $sqlState = $pdo->prepare('SELECT * FROM utilisateur WHERE login=? AND password=?');
        $sqlState->execute([$login, $pwd]);

        if ($sqlState->rowCount() >= 1) {
            $user = $sqlState->fetch(PDO::FETCH_ASSOC);
            $_SESSION['utilisateur'] = $user;

            if ($user['role'] === 'admin') {
                header('Location: index.php');
            } elseif ($user['role'] === 'employe') {
                header('Location: employer_commandes.php');
            } else {
                header('Location: front/index.php');
            }
            exit;
        } else {
            $message = "login ou password incorrectes.";
        }
    } else {
        $message = "login , password sont obligatoires";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'include/nav.php'; ?>
<div class="container py-2">
    <h4>connexion</h4>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>

    <form method="post">
        <label class="form-label">login</label>
        <input type="text" class="form-control" name="login">

        <label class="form-label">password</label>
        <input type="password" class="form-control" name="password">

        <input type="submit" value="Connexion" class="btn btn-primary my-2" name="connexion">
    </form>

    <p>Pas de compte ? <a href="inscription.php">Créer un compte</a></p>
</div>
</body>
</html>

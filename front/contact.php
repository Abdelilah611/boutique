<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../include/database.php';

$messageSucces = null;
$messageErreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $msg = trim($_POST['message'] ?? '');

    if ($nom !== '' && $email !== '' && $msg !== '') {
        $stmt = $pdo->prepare("INSERT INTO contact (nom, email, message, date_envoi) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$nom, $email, $msg]);
        $messageSucces = "Votre message a bien été envoyé. Merci 👍";
    } else {
        $messageErreur = "Tous les champs sont obligatoires.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contactez-nous</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .hero {
            background: linear-gradient(135deg, #0d6efd 0%, #5aa6ff 100%);
            color: #fff;
            padding: 2rem 1rem;
            border-radius: 1rem;
            margin-top: 1rem;
            margin-bottom: 1rem;
        }
        .contact-card {
            background: #fff;
            border: none;
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
        }
    </style>
</head>
<body>
<?php include '../include/nav_front.php'; ?>

<div class="container py-3">
    <div class="hero">
        <h3>Nous contacter</h3>
        <p class="mb-0">Si vous avez des questions ou souhaitez plus d'informations, n'hésitez pas à nous contacter via ce formulaire.</p>
    </div>

    <div class="card contact-card">
        <div class="card-body">
            <?php if ($messageSucces): ?>
                <div class="alert alert-success"><?= $messageSucces ?></div>
            <?php endif; ?>

            <?php if ($messageErreur): ?>
                <div class="alert alert-danger"><?= $messageErreur ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Votre nom</label>
                    <input type="text" name="nom" class="form-control" placeholder="Entrez votre nom">
                </div>
                <div class="mb-3">
                    <label class="form-label">Votre email</label>
                    <input type="email" name="email" class="form-control" placeholder="Entrez votre email">
                </div>
                <div class="mb-3">
                    <label class="form-label">Votre message</label>
                    <textarea name="message" rows="4" class="form-control" placeholder="Écrivez votre message ici"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Envoyer le message</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>

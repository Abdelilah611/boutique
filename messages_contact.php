<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'include/database.php';
if (!isset($_SESSION['utilisateur']) || !in_array($_SESSION['utilisateur']['role'], ['employe', 'admin'])) {
    header('Location: connexion.php');
    exit;
}

$messages = $pdo->query("SELECT * FROM contact ORDER BY date_envoi DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Messages de contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'include/nav.php'; ?>

<div class="container py-3">
    <h4>Messages de contact</h4>
    <?php if (empty($messages)): ?>
        <div class="alert alert-info">Aucun message pour le moment.</div>
    <?php else: ?>
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($messages as $m): ?>
                <tr>
                    <td><?= $m['id'] ?></td>
                    <td><?= htmlspecialchars($m['nom']) ?></td>
                    <td><?= htmlspecialchars($m['email']) ?></td>
                    <td><?= nl2br(htmlspecialchars($m['message'])) ?></td>
                    <td><?= $m['date_envoi'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>

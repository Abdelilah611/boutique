<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'include/database.php';


if (!isset($_SESSION['utilisateur']) || !in_array($_SESSION['utilisateur']['role'], ['admin', 'employe'])) {
    header('Location: connexion.php');
    exit;
}

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("UPDATE commande SET statut = 'validee' WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: detail_commande.php?id=' . $id);
exit;

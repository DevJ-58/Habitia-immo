<?php
require_once __DIR__ . '/../../connexion.php';
header('Content-Type: application/json; charset=UTF-8');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Identifiant invalide.']);
    exit;
}

$bienStmt = $pdo->prepare('SELECT * FROM bien WHERE id = :id');
$bienStmt->execute([':id' => $id]);
$bien = $bienStmt->fetch();

if (!$bien) {
    echo json_encode(['success' => false, 'message' => 'Bien introuvable.']);
    exit;
}

$photoStmt = $pdo->prepare('SELECT chemin_fichier FROM photo WHERE bien_id = :id ORDER BY ordre ASC');
$photoStmt->execute([':id' => $id]);
$photos = $photoStmt->fetchAll(PDO::FETCH_COLUMN);

$commentStmt = $pdo->prepare(
    "SELECT nom_visiteur, message, date_soumission FROM commentaire WHERE bien_id = :id AND statut = 'approuve' ORDER BY date_soumission DESC"
);
$commentStmt->execute([':id' => $id]);
$commentaires = $commentStmt->fetchAll();

echo json_encode([
    'bien' => $bien,
    'photos' => $photos,
    'commentaires' => $commentaires,
], JSON_UNESCAPED_UNICODE);

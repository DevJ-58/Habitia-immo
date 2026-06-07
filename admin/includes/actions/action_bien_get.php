<?php
require_once(__DIR__ . '/../../../connexion.php');
require_once(__DIR__ . '/../../includes/auth_check.php');

header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    echo json_encode(['error' => 'ID invalide']);
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT * FROM bien WHERE id = ?');
    $stmt->execute([$id]);
    $bien = $stmt->fetch();

    if (!$bien) {
        echo json_encode(['error' => 'Bien introuvable']);
        exit;
    }

    $stmt2 = $pdo->prepare('SELECT * FROM photo WHERE bien_id = ? ORDER BY ordre ASC');
    $stmt2->execute([$id]);
    $photos = $stmt2->fetchAll();

    echo json_encode(['bien' => $bien, 'photos' => $photos]);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Erreur base de données']);
}
exit;

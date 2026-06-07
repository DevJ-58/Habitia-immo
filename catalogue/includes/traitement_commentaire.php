<?php
require_once __DIR__ . '/../../connexion.php';
header('Content-Type: application/json; charset=UTF-8');

$bien_id = isset($_POST['bien_id']) ? (int) $_POST['bien_id'] : 0;
$nom_visiteur = trim($_POST['nom_visiteur'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($bien_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Identifiant du bien invalide.']);
    exit;
}

$stmt = $pdo->prepare('SELECT COUNT(*) FROM bien WHERE id = :id');
$stmt->execute([':id' => $bien_id]);
if ($stmt->fetchColumn() === 0) {
    echo json_encode(['success' => false, 'message' => 'Le bien demandé est introuvable.']);
    exit;
}

if ($nom_visiteur === '' || mb_strlen($nom_visiteur, 'UTF-8') > 100) {
    echo json_encode(['success' => false, 'message' => 'Veuillez saisir un nom valide (100 caractères maximum).']);
    exit;
}

if ($message === '') {
    echo json_encode(['success' => false, 'message' => 'Veuillez saisir un message.']);
    exit;
}

try {
    $insert = $pdo->prepare(
        'INSERT INTO commentaire (bien_id, nom_visiteur, message, statut, date_soumission) VALUES (:bien_id, :nom_visiteur, :message, :statut, NOW())'
    );
    $insert->execute([
        ':bien_id' => $bien_id,
        ':nom_visiteur' => $nom_visiteur,
        ':message' => $message,
        ':statut' => 'en_attente',
    ]);

    echo json_encode(['success' => true, 'message' => 'Merci ! Votre commentaire a bien été envoyé et sera publié après validation.']);
} catch (PDOException $e) {
    error_log('Erreur commentaire : ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Une erreur est survenue. Veuillez réessayer plus tard.']);
}

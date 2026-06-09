<?php
require_once __DIR__ . '/../../connexion.php';
header('Content-Type: application/json; charset=UTF-8');

$bien_id    = isset($_POST['bien_id']) ? (int) $_POST['bien_id'] : 0;
$nom        = trim($_POST['nom'] ?? '');
$email      = trim($_POST['email'] ?? '');
$telephone  = trim($_POST['telephone'] ?? '');
$date_visite = trim($_POST['date_visite'] ?? '');
$message    = trim($_POST['message'] ?? '');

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

if ($nom === '' || mb_strlen($nom, 'UTF-8') > 120) {
    echo json_encode(['success' => false, 'message' => 'Veuillez saisir un nom valide (120 caractères maximum).']);
    exit;
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email, 'UTF-8') > 180) {
    echo json_encode(['success' => false, 'message' => 'Veuillez saisir un email valide.']);
    exit;
}

if ($telephone === '' || mb_strlen($telephone, 'UTF-8') > 30) {
    echo json_encode(['success' => false, 'message' => 'Veuillez saisir un téléphone valide (30 caractères maximum).']);
    exit;
}

$dateObject = DateTime::createFromFormat('Y-m-d', $date_visite);
if (!$dateObject || $dateObject->format('Y-m-d') !== $date_visite) {
    echo json_encode(['success' => false, 'message' => 'Veuillez saisir une date de visite valide.']);
    exit;
}

$today = new DateTime('today');
if ($dateObject < $today) {
    echo json_encode(['success' => false, 'message' => 'La date de visite ne peut pas être antérieure à aujourd’hui.']);
    exit;
}

if ($message !== '' && mb_strlen($message, 'UTF-8') > 800) {
    echo json_encode(['success' => false, 'message' => 'Le message ne doit pas dépasser 800 caractères.']);
    exit;
}

try {
    $insert = $pdo->prepare(
        'INSERT INTO reservation_visite (bien_id, nom, email, telephone, date_visite, message, statut, date_creation) VALUES (:bien_id, :nom, :email, :telephone, :date_visite, :message, :statut, NOW())'
    );
    $insert->execute([
        ':bien_id' => $bien_id,
        ':nom' => $nom,
        ':email' => $email,
        ':telephone' => $telephone,
        ':date_visite' => $date_visite,
        ':message' => $message ?: null,
        ':statut' => 'en_attente',
    ]);

    echo json_encode(['success' => true, 'message' => 'Votre demande de réservation a bien été envoyée. Nous vous contacterons sous peu.']);
} catch (PDOException $e) {
    error_log('Erreur reservation : ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Une erreur est survenue. Veuillez réessayer plus tard.']);
}

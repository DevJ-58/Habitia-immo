<?php
// includes/traitement_contact.php
// Traite la soumission du formulaire de contact du site vitrine

require_once __DIR__ . '/init.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

$nom     = trim($_POST['nom']     ?? '');
$email   = trim($_POST['email']   ?? '');
$message = trim($_POST['message'] ?? '');

// Validation
$errors = [];
if (empty($nom))                        $errors[] = 'Le nom est requis.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
                                         $errors[] = 'Un email valide est requis.';
if (empty($message))                    $errors[] = 'Le message est requis.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO message_contact (nom_expediteur, email_expediteur, message)
         VALUES (:nom, :email, :message)'
    );
    $stmt->execute([
        ':nom'     => htmlspecialchars($nom,     ENT_QUOTES, 'UTF-8'),
        ':email'   => htmlspecialchars($email,   ENT_QUOTES, 'UTF-8'),
        ':message' => htmlspecialchars($message, ENT_QUOTES, 'UTF-8'),
    ]);
    echo json_encode(['success' => true, 'message' => 'Message envoyé avec succès.']);
} catch (PDOException $e) {
    error_log('Erreur contact : ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur. Réessayez plus tard.']);
}
exit;

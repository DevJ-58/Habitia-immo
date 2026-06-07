<?php
require_once(__DIR__ . '/../../../connexion.php');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouveau_mdp = $_POST['nouveau_mdp'] ?? '';
    $confirmer_mdp = $_POST['confirmer_mdp'] ?? '';
    
    $nouveau_mdp = trim($nouveau_mdp);
    
    if (empty($nouveau_mdp)) {
        $error = 'Le mot de passe est requis.';
    } elseif (empty($confirmer_mdp)) {
        $error = 'Veuillez confirmer le mot de passe.';
    } elseif ($nouveau_mdp !== $confirmer_mdp) {
        $error = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($nouveau_mdp) < 8) {
        $error = 'Le mot de passe doit contenir au moins 8 caractères.';
    } else {
        try {
            $hash = password_hash($nouveau_mdp, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('UPDATE administrateur SET mot_de_passe = :hash WHERE id = :id');
            $stmt->execute([
                ':hash' => $hash,
                ':id' => $_SESSION['admin_id']
            ]);
            
            $success = 'Mot de passe mis à jour.';
        } catch (PDOException $e) {
            $error = 'Erreur lors de la mise à jour du mot de passe.';
        }
    }
}

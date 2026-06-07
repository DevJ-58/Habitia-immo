<?php
require_once(__DIR__ . '/../../../connexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $commentaire_id = $_POST['id'] ?? '';
    $action = $_POST['action'] ?? '';
    
    if (empty($commentaire_id) || !is_numeric($commentaire_id)) {
        header('Location: ../../commentaires.php');
        exit;
    }
    
    try {
        if ($action === 'supprimer') {
            $stmt = $pdo->prepare('DELETE FROM commentaire WHERE id = :id');
            $stmt->execute([':id' => $commentaire_id]);
        } else {
            $statut_map = [
                'approuver' => 'approuve',
                'masquer' => 'masque'
            ];
            
            if (isset($statut_map[$action])) {
                $stmt = $pdo->prepare('UPDATE commentaire SET statut = :statut WHERE id = :id');
                $stmt->execute([
                    ':statut' => $statut_map[$action],
                    ':id' => $commentaire_id
                ]);
            }
        }
        
        header('Location: ../../commentaires.php');
        exit;
    } catch (PDOException $e) {
        header('Location: ../../commentaires.php?error=1');
        exit;
    }
}

header('Location: ../../commentaires.php');
exit;

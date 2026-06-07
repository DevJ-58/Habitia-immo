<?php
require_once(__DIR__ . '/../../../connexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message_id = $_POST['id'] ?? '';
    $action = $_POST['action'] ?? '';
    
    if (empty($message_id) || !is_numeric($message_id)) {
        header('Location: ../../messages.php');
        exit;
    }
    
    try {
        if ($action === 'supprimer') {
            $stmt = $pdo->prepare('DELETE FROM message_contact WHERE id = :id');
            $stmt->execute([':id' => $message_id]);
        }
        
        header('Location: ../../messages.php');
        exit;
    } catch (PDOException $e) {
        header('Location: ../../messages.php?error=1');
        exit;
    }
}

header('Location: ../../messages.php');
exit;

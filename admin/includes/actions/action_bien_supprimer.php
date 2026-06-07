<?php
require_once(__DIR__ . '/../../../connexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bien_id = $_POST['bien_id'] ?? '';
    
    if (empty($bien_id) || !is_numeric($bien_id)) {
        header('Location: ../../biens.php');
        exit;
    }
    
    try {
        // Get all photos
        $stmt = $pdo->prepare('SELECT chemin_fichier FROM photo WHERE bien_id = :bien_id');
        $stmt->execute([':bien_id' => $bien_id]);
        $photos = $stmt->fetchAll();
        
        // Delete photo files
        foreach ($photos as $photo) {
            $file_path = __DIR__ . '/../../../uploads/' . $photo['chemin_fichier'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        // Delete bien (CASCADE will delete photos and comments)
        $stmt = $pdo->prepare('DELETE FROM bien WHERE id = :id');
        $stmt->execute([':id' => $bien_id]);
        
        header('Location: ../../biens.php?success=1');
        exit;
    } catch (PDOException $e) {
        header('Location: ../../biens.php?error=1');
        exit;
    }
}

header('Location: ../../biens.php');
exit;

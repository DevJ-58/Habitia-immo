<?php
require_once(__DIR__ . '/../../../connexion.php');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bien_id = $_POST['bien_id'] ?? '';
    
    // Handle photo deletion
    if (($_POST['action'] ?? '') === 'delete_photo') {
        $photo_id = $_POST['photo_id'] ?? '';
        if (!empty($photo_id) && is_numeric($photo_id)) {
            try {
                // Get photo path
                $stmt = $pdo->prepare('SELECT chemin_fichier FROM photo WHERE id = :id');
                $stmt->execute([':id' => $photo_id]);
                $photo = $stmt->fetch();
                
                if ($photo) {
                    $file_path = __DIR__ . '/../../uploads/' . $photo['chemin_fichier'];
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                    
                    // Delete from DB
                    $stmt = $pdo->prepare('DELETE FROM photo WHERE id = :id');
                    $stmt->execute([':id' => $photo_id]);
                    
                    $success = 'Photo supprimée.';
                }
            } catch (PDOException $e) {
                $error = 'Erreur lors de la suppression de la photo.';
            }
        }
    } else {
        // Update bien
        $titre = $_POST['titre'] ?? '';
        $description = $_POST['description'] ?? '';
        $type_bien = $_POST['type_bien'] ?? '';
        $localisation = $_POST['localisation'] ?? '';
        $prix = $_POST['prix'] ?? '';
        $statut = $_POST['statut'] ?? '';
        
        $titre = trim($titre);
        $description = trim($description);
        $type_bien = trim($type_bien);
        $localisation = trim($localisation);
        $statut = trim($statut);
        
        if (empty($titre)) {
            $error = 'Le titre est requis.';
        } elseif (empty($description)) {
            $error = 'La description est requise.';
        } elseif (empty($type_bien)) {
            $error = 'Le type de bien est requis.';
        } elseif (empty($localisation)) {
            $error = 'La localisation est requise.';
        } elseif (empty($prix) || !is_numeric($prix) || $prix <= 0) {
            $error = 'Le prix doit être un nombre positif.';
        } elseif (!in_array($statut, ['disponible', 'vendu', 'loue'])) {
            $error = 'Le statut est invalide.';
        } else {
            try {
                $stmt = $pdo->prepare('
                    UPDATE bien SET titre = :titre, description = :description, 
                    type_bien = :type_bien, localisation = :localisation, 
                    prix = :prix, statut = :statut
                    WHERE id = :id
                ');
                $stmt->execute([
                    ':titre' => $titre,
                    ':description' => $description,
                    ':type_bien' => $type_bien,
                    ':localisation' => $localisation,
                    ':prix' => $prix,
                    ':statut' => $statut,
                    ':id' => $bien_id
                ]);
                
                // Handle new photos
                if (!empty($_FILES['photos']['name'][0])) {
                    $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
                    $uploads_dir = __DIR__ . '/../../../uploads';
                    
                    $stmt = $pdo->prepare('SELECT MAX(ordre) as max_ordre FROM photo WHERE bien_id = :bien_id');
                    $stmt->execute([':bien_id' => $bien_id]);
                    $result = $stmt->fetch();
                    $ordre = ($result['max_ordre'] ?? 0) + 1;
                    
                    foreach ($_FILES['photos']['tmp_name'] as $index => $tmp_name) {
                        if (empty($tmp_name)) continue;
                        
                        $mime_type = mime_content_type($tmp_name);
                        if (!in_array($mime_type, $allowed_types)) {
                            continue;
                        }
                        
                        $file_ext = '';
                        if ($mime_type === 'image/jpeg') $file_ext = 'jpg';
                        elseif ($mime_type === 'image/png') $file_ext = 'png';
                        elseif ($mime_type === 'image/webp') $file_ext = 'webp';
                        
                        $filename = uniqid('photo_') . '.' . $file_ext;
                        $file_path = $uploads_dir . '/' . $filename;
                        
                        if (move_uploaded_file($tmp_name, $file_path)) {
                            $stmt = $pdo->prepare('
                                INSERT INTO photo (bien_id, chemin_fichier, ordre)
                                VALUES (:bien_id, :chemin_fichier, :ordre)
                            ');
                            $stmt->execute([
                                ':bien_id' => $bien_id,
                                ':chemin_fichier' => $filename,
                                ':ordre' => $ordre
                            ]);
                            $ordre++;
                        }
                    }
                }
                
                $success = 'Bien modifié avec succès.';
            } catch (PDOException $e) {
                $error = 'Erreur lors de la modification du bien.';
            }
        }
    }
}

header('Content-Type: application/json');

if (!empty($error)) {
    echo json_encode(['success' => false, 'message' => $error]);
} else {
    echo json_encode(['success' => true, 'message' => 'Bien modifié avec succès.']);
}
exit;

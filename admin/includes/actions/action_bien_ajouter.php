<?php
require_once(__DIR__ . '/../../../connexion.php');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation
    $titre = $_POST['titre'] ?? '';
    $description = $_POST['description'] ?? '';
    $type_bien = $_POST['type_bien'] ?? '';
    $localisation = $_POST['localisation'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $statut = $_POST['statut'] ?? '';
    
    // Clean inputs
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
            // Insert bien
            $stmt = $pdo->prepare('
                INSERT INTO bien (titre, description, type_bien, localisation, prix, statut, date_creation)
                VALUES (:titre, :description, :type_bien, :localisation, :prix, :statut, NOW())
            ');
            $stmt->execute([
                ':titre' => $titre,
                ':description' => $description,
                ':type_bien' => $type_bien,
                ':localisation' => $localisation,
                ':prix' => $prix,
                ':statut' => $statut
            ]);
            
            $bien_id = $pdo->lastInsertId();
            
            // Handle photos
            if (!empty($_FILES['photos']['name'][0])) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
                $uploads_dir = __DIR__ . '/../../../uploads';
                
                if (!is_dir($uploads_dir)) {
                    mkdir($uploads_dir, 0755, true);
                }
                
                $ordre = 0;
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
            
            $success = 'Bien ajouté avec succès.';
        } catch (PDOException $e) {
            $error = 'Erreur lors de l\'ajout du bien.';
        }
    }
}

// Réponse JSON — ne jamais laisser ce fichier produire du HTML
header('Content-Type: application/json');

if (!empty($error)) {
    echo json_encode([
        'success' => false,
        'message' => $error
    ]);
} else {
    echo json_encode([
        'success'      => true,
        'message'      => 'Bien ajouté avec succès.',
        'bien'         => [
            'id'           => $bien_id ?? null,
            'titre'        => $titre ?? '',
            'type_bien'    => $type_bien ?? '',
            'localisation' => $localisation ?? '',
            'prix'         => number_format((float)($prix ?? 0), 0, ',', ' ') . ' FCFA',
            'statut'       => $statut ?? '',
        ]
    ]);
}
exit;

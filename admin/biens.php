<?php
require_once(__DIR__ . '/../connexion.php');
require_once(__DIR__ . '/includes/auth_check.php');

$pageTitle = 'Gestion des biens';

try {
    $stmt = $pdo->query('
        SELECT b.id, b.titre, b.type_bien, b.localisation, b.prix, b.statut, b.date_creation,
               (SELECT chemin_fichier FROM photo WHERE bien_id = b.id ORDER BY ordre LIMIT 1) as photo
        FROM bien b
        ORDER BY b.date_creation DESC
    ');
    $biens = $stmt->fetchAll();
} catch (PDOException $e) {
    $biens = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des biens - Administration Habitia</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="icon" href="../site_officiel/assets/habitia.PNG" type="image/png">
</head>
<body>
    <div class="admin-wrapper">
        <?php require_once(__DIR__ . '/includes/sidebar.php'); ?>
        
        <div class="admin-main">
            <?php require_once(__DIR__ . '/includes/topbar.php'); ?>
            
            <div class="admin-content">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; gap: 1rem; flex-wrap: wrap;">
                    <input type="text" class="search-input" placeholder="Rechercher un bien...">
                    <button type="button" class="btn primary" onclick="ouvrirModalAjout()">+ Ajouter un bien</button>
                </div>
                
                <div class="table-wrapper glass-card">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Titre</th>
                                <th>Type</th>
                                <th>Localisation</th>
                                <th>Prix</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($biens as $bien): ?>
                                <tr>
                                    <td>
                                        <?php if ($bien['photo']): ?>
                                            <img src="../uploads/<?php echo htmlspecialchars($bien['photo']); ?>" alt="" class="table-photo">
                                        <?php else: ?>
                                            <div style="width: 50px; height: 50px; background: var(--marron-pale); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; color: var(--marron-profond);">N/A</div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($bien['titre']); ?></td>
                                    <td><?php echo htmlspecialchars($bien['type_bien']); ?></td>
                                    <td><?php echo htmlspecialchars($bien['localisation']); ?></td>
                                    <td><?php echo number_format($bien['prix'], 2, ',', ' '); ?> fcfa</td>
                                    <td><span class="badge <?php echo $bien['statut']; ?>"><?php echo ucfirst($bien['statut']); ?></span></td>
                                    <td><?php echo date('d/m/Y', strtotime($bien['date_creation'])); ?></td>
                                    <td>
                                        <button type="button" class="btn-action modifier" title="Modifier"
                                            onclick="ouvrirModalModifier(<?php echo (int)$bien['id']; ?>)">
                                            <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 21l3-1 11-11 1-3-3 1L4 18l-1 3z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </button>
                                        <form method="POST" action="includes/actions/action_bien_supprimer.php" style="display: inline;">
                                            <input type="hidden" name="bien_id" value="<?php echo $bien['id']; ?>">
                                            <button type="submit" class="btn-action supprimer" data-confirm="Confirmer la suppression de ce bien ?" aria-label="Supprimer" title="Supprimer">
                                                <svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><polyline points="3 6 5 6 21 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- MODALE AJOUT -->
    <div id="modalAjout" class="modal-bien-overlay" aria-hidden="true">
        <div class="modal-bien-box glass-card">
            <div class="modal-bien-header">
                <h3>Ajouter un bien</h3>
                <button type="button" class="modal-bien-close" onclick="fermerModalAjout()">×</button>
            </div>
            <div class="modal-bien-body">
                <form id="formAjout" method="POST" action="includes/actions/action_bien_ajouter.php" enctype="multipart/form-data">

                    <div class="form-group">
                        <label for="add_titre">Titre du bien *</label>
                        <input type="text" id="add_titre" name="titre" placeholder="Ex: Villa avec piscine" required>
                    </div>

                    <div class="form-group">
                        <label for="add_description">Description *</label>
                        <textarea id="add_description" name="description" rows="4" placeholder="Décrivez le bien en détail..." required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="add_type">Type de bien *</label>
                            <input type="text" id="add_type" name="type_bien" placeholder="Maison, Terrain..." required>
                        </div>
                        <div class="form-group">
                            <label for="add_localisation">Localisation *</label>
                            <input type="text" id="add_localisation" name="localisation" placeholder="Ville, quartier..." required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="add_prix">Prix (FCFA) *</label>
                            <input type="number" id="add_prix" name="prix" placeholder="0" min="0" step="1000" required>
                        </div>
                        <div class="form-group">
                            <label for="add_statut">Statut *</label>
                            <select id="add_statut" name="statut" required>
                                <option value="">Choisir un statut</option>
                                <option value="disponible">Disponible</option>
                                <option value="vendu">Vendu</option>
                                <option value="loue">Loué</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Photos (plusieurs autorisées)</label>
                        <div class="upload-zone" id="uploadZoneAjout">
                            <div class="upload-zone-inner">
                                <span class="upload-icon">🖼️</span>
                                <p>Glissez vos photos ici ou <span class="upload-link">parcourir</span></p>
                                <p class="upload-hint">JPG, PNG, WEBP — max 5 Mo par photo</p>
                            </div>
                            <input type="file" id="add_photos" name="photos[]" multiple
                                   accept="image/jpeg,image/png,image/webp" class="upload-input">
                        </div>
                        <div class="photo-preview-grid" id="previewAjout"></div>
                    </div>

                    <div class="modal-bien-footer">
                        <button type="button" class="btn outline" onclick="fermerModalAjout()">Annuler</button>
                        <button type="submit" class="btn primary">Enregistrer le bien</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- MODALE SUCCÈS -->
    <div id="modalSucces" class="modal-bien-overlay" aria-hidden="true">
        <div class="modal-succes-box glass-card">
            <div class="modal-succes-icon">✅</div>
            <h3 class="modal-succes-titre">Bien ajouté avec succès</h3>
            <div class="modal-succes-resume" id="succesResume"></div>
            <div class="modal-succes-actions">
                <button type="button" class="btn primary" onclick="fermerModalSucces()">
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <!-- MODALE MODIFIER -->
    <div id="modalModifier" class="modal-bien-overlay" aria-hidden="true">
        <div class="modal-bien-box glass-card">
            <div class="modal-bien-header">
                <h3>Modifier le bien</h3>
                <button type="button" class="modal-bien-close" onclick="fermerModalModifier()">×</button>
            </div>
            <div class="modal-bien-body" id="modalModifierBody">
                <div class="modal-loading">Chargement...</div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>

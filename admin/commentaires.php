<?php
require_once(__DIR__ . '/../connexion.php');
require_once(__DIR__ . '/includes/auth_check.php');

$pageTitle = 'Commentaires';

try {
    $stmt = $pdo->query('
        SELECT c.id, c.nom_visiteur, c.message, c.date_soumission, c.statut, b.titre
        FROM commentaire c
        JOIN bien b ON c.bien_id = b.id
        ORDER BY c.date_soumission DESC
    ');
    $commentaires = $stmt->fetchAll();
} catch (PDOException $e) {
    $commentaires = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commentaires - Administration Habitia</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="icon" href="../site_officiel/assets/habitia.PNG" type="image/png">
</head>
<body>
    <div class="admin-wrapper">
        <?php require_once(__DIR__ . '/includes/sidebar.php'); ?>
        
        <div class="admin-main">
            <?php require_once(__DIR__ . '/includes/topbar.php'); ?>
            
            <div class="admin-content">
                <div class="filter-tabs">
                    <button class="filter-tab active" data-filter="tous">Tous</button>
                    <button class="filter-tab" data-filter="en_attente">En attente</button>
                    <button class="filter-tab" data-filter="approuve">Approuvés</button>
                    <button class="filter-tab" data-filter="masque">Masqués</button>
                </div>
                
                <div class="table-wrapper glass-card">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Bien</th>
                                <th>Visiteur</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($commentaires as $com): ?>
                                <tr data-status="<?php echo $com['statut']; ?>">
                                    <td><?php echo htmlspecialchars($com['titre']); ?></td>
                                    <td><?php echo htmlspecialchars($com['nom_visiteur']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($com['message'], 0, 80)); ?><?php echo (strlen($com['message']) > 80) ? '...' : ''; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($com['date_soumission'])); ?></td>
                                    <td><span class="badge <?php echo $com['statut']; ?>"><?php echo ucfirst(str_replace('_', ' ', $com['statut'])); ?></span></td>
                                    <td>
                                        <?php if ($com['statut'] !== 'approuve'): ?>
                                            <form method="POST" action="includes/actions/action_commentaire.php" style="display: inline;">
                                                <input type="hidden" name="id" value="<?php echo $com['id']; ?>">
                                                <input type="hidden" name="action" value="approuver">
                                                <button type="submit" class="btn-action approuver" aria-label="Approuver" title="Approuver">
                                                    <svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <?php if ($com['statut'] !== 'masque'): ?>
                                            <form method="POST" action="includes/actions/action_commentaire.php" style="display: inline;">
                                                <input type="hidden" name="id" value="<?php echo $com['id']; ?>">
                                                <input type="hidden" name="action" value="masquer">
                                                <button type="submit" class="btn-action masquer" aria-label="Masquer" title="Masquer">
                                                    <svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M17.94 17.94A10 10 0 0 1 6.06 6.06M1 1l22 22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <form method="POST" action="includes/actions/action_commentaire.php" style="display: inline;">
                                            <input type="hidden" name="id" value="<?php echo $com['id']; ?>">
                                            <input type="hidden" name="action" value="supprimer">
                                            <button type="submit" class="btn-action supprimer" data-confirm="Supprimer ce commentaire ?" aria-label="Supprimer" title="Supprimer">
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
    
    <script src="assets/js/admin.js"></script>
</body>
</html>

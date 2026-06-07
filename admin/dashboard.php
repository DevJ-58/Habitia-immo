<?php
require_once(__DIR__ . '/../connexion.php');
require_once(__DIR__ . '/includes/auth_check.php');

$pageTitle = 'Tableau de bord';

// Get statistics
try {
    // Total biens
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM bien');
    $total_biens = $stmt->fetch()['total'];
    
    // Biens disponibles
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM bien WHERE statut = "disponible"');
    $biens_disponibles = $stmt->fetch()['total'];
    
    // Commentaires en attente
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM commentaire WHERE statut = "en_attente"');
    $commentaires_attente = $stmt->fetch()['total'];
    
    // Messages non lus
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM message_contact WHERE statut = "non_lu"');
    $messages_non_lus = $stmt->fetch()['total'];
    
    // Biens par mois (derniers 12)
    $stmt = $pdo->query('
        SELECT DATE_FORMAT(date_creation, "%Y-%m") AS mois, COUNT(*) AS total 
        FROM bien 
        GROUP BY mois 
        ORDER BY mois ASC 
        LIMIT 12
    ');
    $biens_par_mois = $stmt->fetchAll();
    
    // Statuts des biens
    $stmt = $pdo->query('
        SELECT statut, COUNT(*) AS total 
        FROM bien 
        GROUP BY statut
    ');
    $statuts = $stmt->fetchAll();
    
    // 5 derniers biens
    $stmt = $pdo->query('
        SELECT b.id, b.titre, b.type_bien, b.statut, b.date_creation,
               (SELECT chemin_fichier FROM photo WHERE bien_id = b.id ORDER BY ordre LIMIT 1) as photo
        FROM bien b
        ORDER BY b.date_creation DESC
        LIMIT 5
    ');
    $derniers_biens = $stmt->fetchAll();
    
    // 5 derniers messages
    $stmt = $pdo->query('
        SELECT id, nom_expediteur, email_expediteur, date_envoi, statut
        FROM message_contact
        ORDER BY date_envoi DESC
        LIMIT 5
    ');
    $derniers_messages = $stmt->fetchAll();
    
} catch (PDOException $e) {
    die('Erreur base de données');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Administration Habitia</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="icon" href="../site_officiel/assets/habitia.PNG" type="image/png">
</head>
<body>
    <div class="admin-wrapper">
        <?php require_once(__DIR__ . '/includes/sidebar.php'); ?>
        
        <div class="admin-main">
            <?php require_once(__DIR__ . '/includes/topbar.php'); ?>
            
            <div class="admin-content">
                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card glass-card">
                        <div class="stat-icon-box">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 13h2v8H3zm4-8h2v16H7zm4-2h2v18h-2zm4-2h2v20h-2zm4 4h2v16h-2z"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $total_biens; ?></div>
                            <div class="stat-label">Biens totaux</div>
                        </div>
                    </div>
                    
                    <div class="stat-card glass-card">
                        <div class="stat-icon-box">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $biens_disponibles; ?></div>
                            <div class="stat-label">Disponibles</div>
                        </div>
                    </div>
                    
                    <div class="stat-card glass-card">
                        <div class="stat-icon-box">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $commentaires_attente; ?></div>
                            <div class="stat-label">Commentaires en attente</div>
                        </div>
                    </div>
                    
                    <div class="stat-card glass-card">
                        <div class="stat-icon-box">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path d="M2 6l10 7 10-7"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $messages_non_lus; ?></div>
                            <div class="stat-label">Messages non lus</div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts Grid -->
                <div class="charts-grid">
                    <div class="chart-card glass-card">
                        <h3>Biens ajoutés par mois</h3>
                        <canvas id="chart-biens-mois"></canvas>
                    </div>
                    
                    <div class="chart-card glass-card">
                        <h3>Distribution des statuts</h3>
                        <canvas id="chart-statuts"></canvas>
                    </div>
                </div>
                
                <!-- Tables Grid -->
                <div class="tables-grid">
                    <div>
                        <h2 style="font-size: 1rem; font-weight: 700; color: var(--marron-profond); margin-bottom: 1rem;">Derniers biens ajoutés</h2>
                        <div class="table-wrapper glass-card">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Photo</th>
                                        <th>Titre</th>
                                        <th>Type</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($derniers_biens as $bien): ?>
                                        <tr>
                                            <td>
                                                <?php if ($bien['photo']): ?>
                                                    <img src="../uploads/<?php echo htmlspecialchars($bien['photo']); ?>" alt="" class="table-photo">
                                                <?php else: ?>
                                                    <div style="width: 50px; height: 50px; background: var(--marron-pale); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; color: var(--marron-profond);">N/A</div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars(substr($bien['titre'], 0, 30)); ?></td>
                                            <td><?php echo htmlspecialchars($bien['type_bien']); ?></td>
                                            <td><span class="badge <?php echo $bien['statut']; ?>"><?php echo ucfirst($bien['statut']); ?></span></td>
                                            <td><?php echo date('d/m/Y', strtotime($bien['date_creation'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div>
                        <h2 style="font-size: 1rem; font-weight: 700; color: var(--marron-profond); margin-bottom: 1rem;">Derniers messages reçus</h2>
                        <div class="table-wrapper glass-card">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($derniers_messages as $msg): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($msg['nom_expediteur']); ?></td>
                                            <td><?php echo htmlspecialchars($msg['email_expediteur']); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($msg['date_envoi'])); ?></td>
                                            <td><span class="badge <?php echo $msg['statut']; ?>"><?php echo ucfirst(str_replace('_', ' ', $msg['statut'])); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        window.chartData = {
            biensParMois: <?php echo json_encode($biens_par_mois); ?>,
            statuts: <?php echo json_encode($statuts); ?>
        };
    </script>
    <script src="assets/js/admin.js"></script>
</body>
</html>
